import re

report_html = r"D:\.ai-workspace\comp1841\report\COMP1841_Coursework_Report.html"

with open(report_html, "r", encoding="utf-8") as f:
    content = f.read()

headings = re.findall(r"<h[1-4][^>]*>(.*?)</h[1-4]>", content)
for h in headings:
    # strip inner tags
    clean_h = re.sub(r"<[^>]+>", "", h).strip()
    print(clean_h)
