import subprocess
import os

chrome_paths = [
    r"C:\Program Files\Google\Chrome\Application\chrome.exe",
    r"C:\Program Files (x86)\Google\Chrome\Application\chrome.exe",
    os.path.expandvars(r"%LOCALAPPDATA%\Google\Chrome\Application\chrome.exe")
]

chrome = None
for p in chrome_paths:
    if os.path.exists(p):
        chrome = p
        break

if not chrome:
    raise FileNotFoundError("Google Chrome not found on system!")

html_path = r"D:\.ai-workspace\comp1841\report\COMP1841_Coursework_Report.html"
pdf_path = r"D:\.ai-workspace\comp1841\report\COMP1841_Coursework_Report.pdf"

print(f"Using Chrome: {chrome}")
print(f"Compiling: {html_path} -> {pdf_path}")

cmd = [
    chrome,
    "--headless=new",
    "--disable-gpu",
    "--no-pdf-header-footer",
    "--run-all-compositor-stages-before-draw",
    f"--print-to-pdf={pdf_path}",
    html_path
]

res = subprocess.run(cmd, capture_output=True, text=True)
if os.path.exists(pdf_path):
    size_mb = os.path.getsize(pdf_path) / (1024 * 1024)
    print(f"SUCCESS! Generated PDF: {size_mb:.2f} MB ({os.path.getsize(pdf_path)} bytes)")
else:
    print(f"ERROR: PDF not found. Output: {res.stdout} | Stderr: {res.stderr}")
