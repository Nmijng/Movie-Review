report_html = r"D:\.ai-workspace\comp1841\report\COMP1841_Coursework_Report.html"

with open(report_html, "r", encoding="utf-8") as f:
    text = f.read()

# Let's inspect Section 3 intro or overview
import re
m = re.search(r'(<h1>3\. Annotated System Walkthrough</h1>.*?)(?=<h2>3\.1)', text, re.DOTALL)
if m:
    print(m.group(1))
else:
    m = re.search(r'(<h[12][^>]*>.*?Annotated System Walkthrough.*?</h[12]>.*?)(?=<h2>3\.1)', text, re.DOTALL)
    if m:
        print(m.group(1))
