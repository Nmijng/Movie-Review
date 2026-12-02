import re

report_html = r"D:\.ai-workspace\comp1841\report\COMP1841_Coursework_Report.html"

with open(report_html, "r", encoding="utf-8") as f:
    text = f.read()

for line in text.splitlines():
    if "3.8" in line or "A.5" in line or "Moderation" in line:
        print(line[:120])
