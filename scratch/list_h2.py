report_html = r"D:\.ai-workspace\comp1841\report\COMP1841_Coursework_Report.html"

with open(report_html, "r", encoding="utf-8") as f:
    text = f.read()

import re
matches = re.findall(r'<h2>(.*?)</h2>', text)
for i, m in enumerate(matches):
    print(f"{i+1}. {m}")
