report_html = r"D:\.ai-workspace\comp1841\report\COMP1841_Coursework_Report.html"

with open(report_html, "r", encoding="utf-8") as f:
    text = f.read()

import re

# Split by h2
parts = re.split(r'(<h2>.*?</h2>)', text)
for i in range(1, len(parts), 2):
    h2 = parts[i]
    body = parts[i+1] if i+1 < len(parts) else ""
    # print header and length of body
    print(f"HEADER: {h2} -> Body length: {len(body)} chars")
