md_path = r"D:\.ai-workspace\comp1841\report\COMP1841_Coursework_Report.md"
with open(md_path, "r", encoding="utf-8") as f:
    text = f.read()

print("Length of COMP1841_Coursework_Report.md:", len(text))
print("First 500 chars:\n", text[:500])
