$root = ".\docs"

$requiredFiles = @(
    "README.md",
    "Documentation-Master-Plan.md",
    "01_Business\Project-Details.md",
    "01_Business\Business-Overview.md",
    "01_Business\Target-Audience.md",
    "01_Business\Services.md",
    "01_Business\Pricing-Strategy.md",
    "01_Business\Revenue-Model.md",
    "02_Requirements\Project-Requirements.md",
    "02_Requirements\Functional-Requirements.md",
    "02_Requirements\Non-Functional-Requirements.md",
    "02_Requirements\User-Roles-and-Permissions.md",
    "02_Requirements\Service-Catalog-and-Configurable-Cards.md",
    "02_Requirements\Multilingual-Requirements.md",
    "02_Requirements\Security-Requirements.md",
    "03_Architecture\System-Architecture.md",
    "03_Architecture\Website-Pages-and-Routes.md",
    "03_Architecture\Homepage-Layout-and-Section-Order.md",
    "03_Architecture\View-File-Architecture.md",
    "03_Architecture\CSS-JavaScript-Architecture.md",
    "03_Architecture\Asset-and-Image-Architecture.md",
    "03_Architecture\Database-Architecture.md",
    "03_Architecture\Folder-Structure.md",
    "04_Design\Design-Guidelines.md",
    "04_Design\Brand-Identity.md",
    "04_Design\Color-Palette.md",
    "04_Design\Typography.md",
    "04_Design\Component-Design-Guidelines.md",
    "04_Design\Service-Card-Design-Guidelines.md",
    "04_Design\Responsive-Design-Guidelines.md",
    "06_Setup\Development-Environment.md",
    "06_Setup\Documentation-Folder-Setup.md",
    "06_Setup\WAMP-Setup.md",
    "06_Setup\CodeIgniter-Setup.md",
    "06_Setup\TailwindCSS-Setup.md",
    "06_Setup\Project-Installation.md",
    "07_Project-Management\Development-Process.md",
    "07_Project-Management\Project-Plan.md",
    "07_Project-Management\Project-Timeline.md",
    "07_Project-Management\Milestones.md",
    "07_Project-Management\Change-Management.md",
    "08_Decisions\Decision-Log.md",
    "09_Questions-Answers\General-Questions.md",
    "09_Questions-Answers\Technical-Questions.md",
    "09_Questions-Answers\Design-Questions.md",
    "09_Questions-Answers\Business-Questions.md",
    "10_Progress\Project-Status.md",
    "10_Progress\Completed-Tasks.md",
    "10_Progress\Pending-Tasks.md",
    "10_Progress\Development-Log.md",
    "11_Development\Coding-Standards.md",
    "11_Development\PHP-Guidelines.md",
    "11_Development\CSS-Guidelines.md",
    "11_Development\JavaScript-Guidelines.md",
    "11_Development\Troubleshooting.md",
    "12_Modules\README.md",
    "13_Deployment\Hosting-Requirements.md",
    "13_Deployment\Server-Configuration.md",
    "13_Deployment\Deployment-Guide.md",
    "13_Deployment\Backup-Strategy.md",
    "13_Deployment\Maintenance-Guide.md"
)

Write-Host "`n===== REQUIRED FILES ====="
$missing = @($requiredFiles | Where-Object {
    !(Test-Path (Join-Path $root $_))
})
if ($missing.Count -eq 0) {
    Write-Host "PASS: All required files exist."
} else {
    Write-Host "MISSING FILES:"
    $missing
}

Write-Host "`n===== PROMPTS ====="
$prompts = @(Get-ChildItem "$root\05_Prompts" -Filter "*.md")
Write-Host "Prompt Markdown files: $($prompts.Count)"
if ($prompts.Count -eq 15) {
    Write-Host "PASS: All 15 prompts exist."
} else {
    Write-Host "CHECK: Expected 15 prompts."
}

Write-Host "`n===== MODULE READMES ====="
$modules = @(
    "Announcement-Bar", "Navigation", "Hero-Slider",
    "Trust-Indicators", "About", "Services", "Pricing",
    "Why-Choose-Us", "How-It-Works", "Testimonials",
    "FAQ", "Final-CTA", "Footer"
)
$missingModules = @($modules | Where-Object {
    !(Test-Path "$root\12_Modules\$_\README.md")
})
if ($missingModules.Count -eq 0) {
    Write-Host "PASS: All 13 module READMEs exist."
} else {
    Write-Host "Missing module READMEs:"
    $missingModules
}

Write-Host "`n===== OUTDATED REFERENCES ====="
$patterns = @(
    "Typography-and-Fonts.md",
    "UI-Components-Guidelines.md",
    "02_Requirements/Project-Details.md"
)
$oldReferences = @(
    Get-ChildItem $root -Recurse -Filter "*.md" |
    Select-String -Pattern $patterns
)
if ($oldReferences.Count -eq 0) {
    Write-Host "PASS: No outdated references found."
} else {
    $oldReferences | Select-Object Path, LineNumber, Line
}

Write-Host "`n===== DUPLICATE FILE ====="
if (!(Test-Path "$root\02_Requirements\Project-Details.md")) {
    Write-Host "PASS: Duplicate Project-Details file is absent."
} else {
    Write-Host "CHECK: Duplicate file still exists."
}