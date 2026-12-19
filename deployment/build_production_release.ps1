[CmdletBinding()]
param(
    [ValidatePattern('\A[A-Za-z0-9][A-Za-z0-9_-]{0,63}\z')]
    [string]$Version = (Get-Date -Format 'yyyyMMdd-HHmmss'),
    [switch]$ReviewOnly
)

Set-StrictMode -Version Latest
$ErrorActionPreference = 'Stop'
$projectRoot = (Resolve-Path -LiteralPath (Join-Path $PSScriptRoot '..')).Path
if (!(Test-Path -LiteralPath (Join-Path $projectRoot '.git'))) { throw 'Git repository required.' }
$sha = git -C $projectRoot rev-parse --verify HEAD
if ($LASTEXITCODE -ne 0 -or !$sha) { throw 'Cannot determine Git revision.' }
$changes = git -C $projectRoot status --porcelain --untracked-files=normal
if ($LASTEXITCODE -ne 0) { throw 'Cannot verify worktree.' }
if ($changes -and !$ReviewOnly) { throw 'Production requires a clean Git worktree. Use -ReviewOnly for local verification.' }

# The public document root is a build output, not a copy of the authoring tree.
# New pages and assets require explicit review, even for an allowed extension.
$publicFiles = @(
    'index.html', 'style.css', 'script.js', 'robots.txt', 'sitemap.xml',
    'assets/css/case-study.css',
    'assets/img/anas.png', 'assets/img/favicon.svg', 'assets/img/og-banner-v2.png',
    'assets/img/organizations/al-nada.jpg',
    'assets/img/organizations/candid-foundation.png',
    'assets/img/organizations/health-charity-al-qutifa.png',
    'assets/img/organizations/onsur-current.jpg',
    'assets/img/organizations/syrian-technocrats.svg',
    'assets/img/organizations/terre-des-hommes.svg',
    'assets/img/organizations/unicef.svg',
    'assets/img/projects/bkhidmetak.png',
    'assets/img/projects/eventflow.png',
    'assets/img/projects/masar.png',
    'assets/img/projects/masrofna.png',
    'assets/img/projects/more-clarity.png',
    'assets/img/projects/najjarbooks.png',
    'assets/img/projects/rahlet-hamlna.png',
    'assets/docs/Anas_AlNajjar_CV_Regional_EN.pdf',
    'assets/docs/Anas_AlNajjar_Capability_Statement_EN.pdf',
    'assets/docs/Anas_AlNajjar_Portfolio_EN.pdf',
    'assets/docs/ERPNext_Case_Study_EN.pdf',
    'assets/docs/ERPNext_Case_Study_AR.pdf',
    'assets/docs/Candid_Syria_History_Lab_EN.pdf',
    'assets/docs/Candid_Syria_History_Lab_AR.pdf',
    'assets/docs/KoBo_Case_Reporting_EN.pdf',
    'assets/docs/KoBo_Case_Reporting_AR.pdf',
    'assets/docs/Legal_Practice_System_Case_Study_EN.pdf'
)
$studies = @{
    'erpnext-case-management' = @(
        'figure-01-centralized-child-registry.png', 'figure-02-integrated-case-profile.png',
        'figure-03-case-plan-interventions.png', 'figure-04-data-quality-validation.png',
        'figure-05-role-based-permissions.png', 'figure-06-operational-dashboard.png'
    )
    'candid-syria-history-lab' = @(
        'figure-01-live-check-in.webp', 'figure-02-operations-desk.webp',
        'figure-03-eventflow-dashboard.webp', 'figure-04-eventflow-reception.webp',
        'figure-05-qr-pass-preview.webp', 'figure-06-project-team.webp',
        'figure-07-eventflow-live-studio.webp'
    )
    'kobo-case-reporting' = @('case-report.png', 'referrals.jpg', 'validation.png')
}
foreach ($slug in $studies.Keys) {
    $publicFiles += @("projects/$slug/index.html", "projects/$slug/ar/index.html")
    foreach ($asset in $studies[$slug]) { $publicFiles += "assets/case-studies/$slug/$asset" }
}

# Work OS is mounted at /os. Keep the existing CLI worker and PHP dependencies,
# never the instance config or contents of the two persistent storage directories.
$osFiles = @(
    '.htaccess', 'storage/.htaccess', 'assets/style.css', 'cron/send_reminders.php',
    'account_settings.php', 'contact_form.php', 'contact_view.php', 'contacts.php',
    'content_module_setup.php', 'content_plan.php', 'content_topic.php', 'content_topic_form.php',
    'dashboard.php', 'forgot_password.php', 'index.php', 'interview_form.php',
    'job_document.php', 'job_form.php', 'job_view.php', 'jobs.php', 'login.php', 'logout.php',
    'organization_form.php', 'organization_view.php', 'organizations.php',
    'portfolio_album.php', 'portfolio_album_feed.php', 'portfolio_media_file.php',
    'register.php', 'reset_password.php', 'system_update.php', 'verify_email.php',
    'includes/auth.php', 'includes/bootstrap.php', 'includes/content_migrations.php',
    'includes/content_options.php', 'includes/content_plan_seed.php',
    'includes/layout_bottom.php', 'includes/layout_top.php', 'includes/mailer.php',
    'includes/options.php', 'includes/reminders.php', 'includes/system_migrations.php',
    # Read by includes/content_migrations.php; schema only, not a database dump.
    'sql/migrations/20260721_001_content_module_tables.sql'
)
$runtimeFiles = @('Dockerfile', 'docker-compose.yml', '.dockerignore', 'backup.sh', '.env.example', 'cron.example')
$web = 'source/public_html'
$files = @{}
foreach ($file in $publicFiles) { $files.Add("$web/$file", "portfolio/$file") }
# Keep the legacy ATS download URL on the same approved CV.
$files.Add("$web/assets/docs/Anas_AlNajjar_CV_ATS_EN.pdf", 'portfolio/assets/docs/Anas_AlNajjar_CV_Regional_EN.pdf')
foreach ($file in $osFiles) { $files.Add("$web/os/$file", $file) }
foreach ($file in $runtimeFiles) { $files.Add($file, "deploy/production/$file") }
$files.Add("$web/.htaccess", 'deploy/production/portfolio.htaccess')
$files.Add('DEPLOYMENT.md', 'docs/DEPLOYMENT.md')

function Assert-NotLink([string]$Path) {
    $item = Get-Item -LiteralPath $Path -Force
    if ($item.Attributes -band [IO.FileAttributes]::ReparsePoint) { throw "Links not allowed: $Path" }
}

# Check every ancestor before copying. A junction inside assets must not import
# data from outside the checkout. Never remove an earlier release on collision.
foreach ($file in $files.Values) {
    $source = $projectRoot
    foreach ($segment in $file.Split('/')) {
        $source = Join-Path $source $segment
        Assert-NotLink $source
    }
    if (![IO.File]::Exists($source)) { throw "Missing runtime file: $file" }
}
if (Get-Content -LiteralPath (Join-Path $projectRoot $files['.env.example']) | Where-Object { $_ -notmatch '^[A-Za-z_][A-Za-z_0-9]*=$' }) {
    throw 'Only empty assignments are allowed in .env.example.'
}

$releaseRoot = Join-Path $projectRoot 'release'
[void][IO.Directory]::CreateDirectory($releaseRoot)
Assert-NotLink $releaseRoot
$kind = if ($ReviewOnly) { 'review-only' } else { 'production' }
$stageRoot = Join-Path $releaseRoot "anas-$kind-$Version"
$zipPath = "$stageRoot.zip"
if (Test-Path -LiteralPath $zipPath) { throw 'Archive exists. Choose a new version.' }
[void](New-Item -ItemType Directory -Path $stageRoot)

$expected = @{}
foreach ($relative in $files.Keys) {
    $source = Join-Path $projectRoot $files[$relative]
    $target = Join-Path $stageRoot $relative
    [void][IO.Directory]::CreateDirectory([IO.Path]::GetDirectoryName($target))
    [IO.File]::Copy($source, $target, $false)
    $expected.Add($relative, (Get-FileHash -LiteralPath $source -Algorithm SHA256).Hash)
}
$emptyDirs = @("$web/os/storage/documents/", "$web/os/storage/portfolio/")
foreach ($dir in $emptyDirs) { [void][IO.Directory]::CreateDirectory((Join-Path $stageRoot $dir)) }

if ($ReviewOnly) {
    $marker = 'REVIEW_ONLY.txt'
    $revision = "NOT FOR DEPLOYMENT. Local working copy; base revision: $sha"
} else {
    $marker = 'RELEASE_SHA'
    $revision = $sha
}
$markerFile = Join-Path $stageRoot $marker
Set-Content -LiteralPath $markerFile -Value $revision -Encoding ascii
$expected.Add($marker, (Get-FileHash -LiteralPath $markerFile).Hash)
$manifest = Join-Path $stageRoot 'SHA256SUMS.txt'
$lines = foreach ($relative in ($expected.Keys | Sort-Object)) {
    '{0}  {1}' -f $expected[$relative].ToLowerInvariant(), $relative
}
[IO.File]::WriteAllText($manifest, ($lines -join "`n") + "`n", [Text.Encoding]::ASCII)
$expected.Add('SHA256SUMS.txt', (Get-FileHash -LiteralPath $manifest).Hash)

$staged = @(Get-ChildItem -LiteralPath $stageRoot -File -Recurse -Force)
if ($staged.Count -ne $expected.Count) { throw 'Staged file count mismatch.' }
foreach ($item in $staged) {
    $key = $item.FullName.Substring($stageRoot.Length + 1).Replace('\','/')
    Assert-NotLink $item.FullName
    if (!$expected.ContainsKey($key) -or (Get-FileHash -LiteralPath $item.FullName).Hash -ne $expected[$key]) {
        throw "Unexpected or modified staged file: $key"
    }
}

# Write only checked entries with portable separators. Include empty mount points,
# never .gitkeep files. Publish the local ZIP name only after verifying its bytes.
Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem
$partial = "$zipPath.partial"
$zip = [IO.Compression.ZipFile]::Open($partial, [IO.Compression.ZipArchiveMode]::Create)
try {
    foreach ($key in ($expected.Keys | Sort-Object)) {
        [void][IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip, (Join-Path $stageRoot $key), $key)
    }
    foreach ($dir in $emptyDirs) { [void]$zip.CreateEntry($dir) }
} finally { $zip.Dispose() }

$zip = [IO.Compression.ZipFile]::OpenRead($partial)
try {
    $remaining = $expected.Clone()
    foreach ($entry in $zip.Entries) {
        $key = $entry.FullName
        if ($key -cin $emptyDirs -and $entry.Length -eq 0) { continue }
        if (!$remaining.ContainsKey($key)) { throw "Unexpected ZIP entry: $key" }
        $stream = $entry.Open()
        try {
            if ((Get-FileHash -InputStream $stream -Algorithm SHA256).Hash -ne $remaining[$key]) {
                throw "ZIP verification failed: $key"
            }
        } finally { $stream.Dispose() }
        $remaining.Remove($key)
    }
    if ($remaining.Count) { throw 'Incomplete ZIP archive.' }
} finally { $zip.Dispose() }
[IO.File]::Move($partial, $zipPath)
Write-Output $zipPath
