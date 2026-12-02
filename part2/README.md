# COMP1841 Coursework — Part 2 & Part 3 Design Documentation

This folder (`part2/`) contains all formal design deliverables for the MovieReview CRUD platform:
- **Wireframes** (Desktop and Mobile)
- **Navigation Diagram** (Site Map & User Flow)
- **Entity Relationship Diagram (ERD)** (3NF Database Schema)
- **Master Design Report** (`system_design_report.md`)
- **Interactive Presentation Hub** (`index.html`)

---

## 📂 Folder Structure

```
C:\xampp\htdocs\COMP1841\coursework\part2/
├── index.html                     <-- Interactive Presentation Hub (Open in browser)
├── system_design_report.md        <-- Full academic report section (for Part 3 coursework report)
├── README.md                      <-- This overview file
│
├── erd/                           <-- Entity Relationship Diagram (Strict 3NF)
│   ├── erd_diagram.svg            <-- High-resolution vector ERD graphic (12 tables)
│   ├── erd_specification.md       <-- Data dictionary, 15 Foreign Keys, Mermaid code
│   ├── erd_viewer.html            <-- Interactive zoomable ERD viewer
│   ├── normalization_analysis.md  <-- Step-by-step normalisation proofs (UNF -> 1NF -> 2NF -> 3NF)
│   └── generate_erd_svg.php       <-- Generator script
│
├── navigation/                    <-- Navigation Structure & User Flow
│   ├── navigation_diagram.svg     <-- High-resolution vector Navigation graphic
│   ├── navigation_specification.md<-- Routing table, access tiers, Mermaid code
│   ├── navigation_viewer.html     <-- Interactive zoomable Navigation viewer
│   └── generate_nav_svg.php       <-- Generator script
│
└── wireframes/                    <-- UI/UX Wireframe Blueprints
    ├── wireframes.md              <-- Full wireframe specifications for 8 views
    ├── wireframes_desktop.svg     <-- Desktop blueprint vector (1280px+)
    ├── wireframes_mobile.svg      <-- Mobile responsive blueprint vector (375px)
    ├── wireframes_viewer.html     <-- Interactive gallery with desktop/mobile toggle
    └── generate_wireframes_svg.php<-- Generator script
```

---

## 🚀 How to View and Use These Deliverables

### Option 1: Open the Interactive Hub in Your Browser
Navigate to:
```
http://localhost/COMP1841/coursework/part2/index.html
```
Or open the file directly in your browser:
[`part2/index.html`](file:///C:/xampp/htdocs/COMP1841/coursework/part2/index.html)

### Option 2: Individual Interactive Viewers
- **ERD Viewer:** [`part2/erd/erd_viewer.html`](file:///C:/xampp/htdocs/COMP1841/coursework/part2/erd/erd_viewer.html)
- **Navigation Viewer:** [`part2/navigation/navigation_viewer.html`](file:///C:/xampp/htdocs/COMP1841/coursework/part2/navigation/navigation_viewer.html)
- **Wireframe Viewer:** [`part2/wireframes/wireframes_viewer.html`](file:///C:/xampp/htdocs/COMP1841/coursework/part2/wireframes/wireframes_viewer.html)

### Option 3: Direct Vector Graphics (For Word / PDF Report)
The vector SVGs can be directly dragged and dropped into Microsoft Word or converted to PDF/PNG:
- [`part2/erd/erd_diagram.svg`](file:///C:/xampp/htdocs/COMP1841/coursework/part2/erd/erd_diagram.svg)
- [`part2/navigation/navigation_diagram.svg`](file:///C:/xampp/htdocs/COMP1841/coursework/part2/navigation/navigation_diagram.svg)
- [`part2/wireframes/wireframes_desktop.svg`](file:///C:/xampp/htdocs/COMP1841/coursework/part2/wireframes/wireframes_desktop.svg)
- [`part2/wireframes/wireframes_mobile.svg`](file:///C:/xampp/htdocs/COMP1841/coursework/part2/wireframes/wireframes_mobile.svg)
