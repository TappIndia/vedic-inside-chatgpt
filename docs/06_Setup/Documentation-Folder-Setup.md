# Documentation Folder Setup – Vedic Insight

## 1. Document Information

| Property | Details |
|---|---|
| Project | Vedic Insight |
| Project Owner | TappIndia |
| Document Name | Documentation-Folder-Setup.md |
| Category | Project Setup |
| Version | 1.0 |
| Status | Completed |
| Created Date | 05 December 2026 |

---

## 2. Purpose

This document explains how to create the complete documentation directory structure for the Vedic Insight project using Windows PowerShell.

The command creates the main `docs` directory and all 15 documentation subdirectories.

---

## 3. Prerequisites

Before executing the command:

1. Windows PowerShell must be available.
2. The Vedic Insight project root directory must already exist.
3. PowerShell must be opened inside the project root directory.

**Project Root Folder:**

`Vedic-Insight-chatgpt`

---

## 4. Documentation Directory Structure

```text
docs/
│
├── 01_Business/
├── 02_Requirements/
├── 03_Architecture/
├── 04_Design/
├── 05_Prompts/
├── 06_Setup/
├── 07_Project-Management/
├── 08_Decisions/
├── 09_Questions-Answers/
├── 10_Progress/
├── 11_Development/
├── 12_Modules/
├── 13_Deployment/
├── 14_Reports/
└── 15_Archives/
```

---

## 5. PowerShell Command

### Step 1: Open Project Root Directory

Open PowerShell inside your Vedic Insight project root directory.

Alternatively, execute:

```powershell
Set-Location "C:\path\to\Vedic-Insight-chatgpt"
```

Replace the example path with your actual project path.

### Step 2: Create Documentation Directories

Execute the following PowerShell command:

```powershell
$base = "docs"

$folders = @(
    "01_Business",
    "02_Requirements",
    "03_Architecture",
    "04_Design",
    "05_Prompts",
    "06_Setup",
    "07_Project-Management",
    "08_Decisions",
    "09_Questions-Answers",
    "10_Progress",
    "11_Development",
    "12_Modules",
    "13_Deployment",
    "14_Reports",
    "15_Archives"
)

New-Item -ItemType Directory -Path $base -Force | Out-Null

foreach ($folder in $folders) {
    New-Item -ItemType Directory -Path "$base\$folder" -Force | Out-Null
}

Write-Host "Vedic Insight documentation folders created successfully!" -ForegroundColor Green

Get-ChildItem $base -Directory | Select-Object Name
```

---

## 6. Expected Output

After successful execution, PowerShell should display:

```text
Vedic Insight documentation folders created successfully!

Name
----
01_Business
02_Requirements
03_Architecture
04_Design
05_Prompts
06_Setup
07_Project-Management
08_Decisions
09_Questions-Answers
10_Progress
11_Development
12_Modules
13_Deployment
14_Reports
15_Archives
```

---

## 7. Verification Command

To verify that all documentation directories exist, execute:

```powershell
Get-ChildItem ".\docs" -Directory | Select-Object Name
```

To count the created directories:

```powershell
(Get-ChildItem ".\docs" -Directory).Count
```

Expected result:

```text
15
```

---

## 8. Safety Notes

- The command does not delete existing files.
- Existing directories will remain intact.
- The `-Force` parameter allows existing directories to be reused.
- The command can be executed again without duplicating directories.
- The command creates directories only; it does not create Markdown files.

---

## 9. Completion Checklist

- [ ] Project root directory opened in PowerShell.
- [ ] Documentation creation command executed.
- [ ] Main `docs` directory created.
- [ ] All 15 subdirectories created.
- [ ] Directory structure verified.
- [ ] This setup procedure documented.

---

## 10. Related Documents

- `docs/README.md` – Master Documentation Index
- `docs/01_Business/Project-Details.md` – Project Information
- `docs/02_Requirements/Project-Requirements.md` – Project Requirements
- `docs/07_Project-Management/Development-Process.md` – Development Workflow

---

**Project:** Vedic Insight  
**Owner:** TappIndia  
**Document Status:** Completed  
**Version:** 1.0