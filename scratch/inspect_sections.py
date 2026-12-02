import re

report_html = r"D:\.ai-workspace\comp1841\report\COMP1841_Coursework_Report.html"

with open(report_html, "r", encoding="utf-8") as f:
    text = f.read()

# find 3.8 section
m = re.search(r'(<h3>3\.8.*?)(?=<h3>|<h2|$)', text, re.DOTALL)
if m:
    print("=== SECTION 3.8 ===")
    print(m.group(1)[:2500])

# find A.5 section
m2 = re.search(r'(<h3>A\.5.*?)(?=<h3>|<h2|$)', text, re.DOTALL)
if m2:
    print("\n=== APPENDIX A.5 ===")
    print(m2.group(1)[:2500])
