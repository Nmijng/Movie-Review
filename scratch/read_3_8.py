report_html = r"D:\.ai-workspace\comp1841\report\COMP1841_Coursework_Report.html"

with open(report_html, "r", encoding="utf-8") as f:
    text = f.read()

start_pos = text.find("<h2>3.8 Admin Moderation Queue")
if start_pos != -1:
    end_pos = text.find("<h2>3.9", start_pos)
    print(text[start_pos:end_pos if end_pos != -1 else start_pos + 4000])
