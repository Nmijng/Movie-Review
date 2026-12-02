import re

report_html_path = r"D:\.ai-workspace\comp1841\report\COMP1841_Coursework_Report.html"

with open(report_html_path, "r", encoding="utf-8") as f:
    html = f.read()

print(f"Current length: {len(html)} characters")
