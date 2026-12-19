"""Add reproducible metadata and embedded-font page numbering to case-study PDFs."""

from __future__ import annotations

import io
import json
import re
import unicodedata
from pathlib import Path

from pypdf import PdfReader, PdfWriter
from reportlab.pdfbase import pdfmetrics
from reportlab.pdfbase.ttfonts import TTFont
from reportlab.pdfgen import canvas


PORTFOLIO_ROOT = Path(__file__).resolve().parents[1]
PROJECTS_PATH = PORTFOLIO_ROOT / "content" / "projects"
DOCS_PATH = PORTFOLIO_ROOT / "assets" / "docs"


def register_page_font() -> str:
    import reportlab

    font_path = Path(reportlab.__file__).resolve().parent / "fonts" / "Vera.ttf"
    font_name = "CaseStudyPageNumber"
    pdfmetrics.registerFont(TTFont(font_name, str(font_path)))
    return font_name


def overlay_for_page(width: float, height: float, page: int, total: int, lang: str, font: str) -> PdfReader:
    stream = io.BytesIO()
    layer = canvas.Canvas(
        stream,
        pagesize=(width, height),
        initialFontName=font,
        initialFontSize=7,
        initialLeading=8.4,
    )
    layer.setFillColorRGB(0.35, 0.43, 0.49)
    layer.setFont(font, 7)
    label = f"{page:02d} / {total:02d}"
    if lang == "ar":
        layer.drawString(45, 20, label)
    else:
        layer.drawRightString(width - 45, 20, label)
    layer.save()
    stream.seek(0)
    return PdfReader(stream)


def normalize_arabic_maps(writer: PdfWriter) -> None:
    """Keep the rendered glyphs, but map contextual forms to searchable Arabic."""
    def unicode_hex(code: int) -> str:
        text = unicodedata.normalize("NFKC", chr(code))
        return "<" + text.encode("utf-16-be").hex().upper() + ">"

    def replace(match: re.Match) -> str:
        first, last, start = match.groups()
        code = int(start, 16)
        if not last:
            return first + " " + unicode_hex(code)
        count = int(last[1:-1], 16) - int(first[1:-1], 16) + 1
        values = " ".join(unicode_hex(code + i) for i in range(count))
        return f"{first} {last} [{values}]"

    seen = set()
    for page in writer.pages:
        for ref in page["/Resources"]["/Font"].values():
            cmap = ref.get_object()["/ToUnicode"]
            if id(cmap) in seen:
                continue
            seen.add(id(cmap))
            original = cmap.get_data().decode("ascii")
            updated = re.sub(r"^(<[0-9A-F]+>) (?:(<[0-9A-F]+>) )?<(FE[789A-F][0-9A-F])>$",
                             replace, original, flags=re.MULTILINE)
            if updated != original:
                cmap.set_data(updated.encode("ascii"))


def finalize(project: dict, lang: str) -> None:
    filename = project["pdf"][f"filename_{lang}"]
    path = DOCS_PATH / filename
    source = PdfReader(str(PORTFOLIO_ROOT / ".build" / "case-studies" / project["slug"] / f"{lang}.pdf"))
    writer = PdfWriter()
    writer.clone_document_from_reader(source)
    if lang == "ar":
        normalize_arabic_maps(writer)
    total = len(source.pages)
    font = register_page_font()

    for index, page in enumerate(writer.pages, start=1):
        width = float(page.mediabox.width)
        height = float(page.mediabox.height)
        overlay = overlay_for_page(width, height, index, total, lang, font)
        page.merge_page(overlay.pages[0])

    locale = project["locales"][lang]
    writer.add_metadata(
        {
            "/Title": locale["meta_title"],
            "/Author": project["pdf"]["author"],
            "/Subject": locale["meta_description"],
            "/Keywords": ", ".join(project["pdf"].get("keywords", project.get("topics", []))),
            "/Language": lang,
            "/Creator": "Anas portfolio case-study generator",
            "/Producer": "Chromium and pypdf",
        }
    )

    temporary = path.with_suffix(".tmp.pdf")
    with temporary.open("wb") as handle:
        writer.write(handle)
    temporary.replace(path)
    print(f"Finalized {path} ({total} pages)")


if __name__ == "__main__":
    for project_path in sorted(PROJECTS_PATH.glob("*.json")):
        project_data = json.loads(project_path.read_text(encoding="utf-8"))
        if project_data.get("pdf", {}).get("enabled", True) is not True:
            continue
        for language in ("en", "ar"):
            finalize(project_data, language)
