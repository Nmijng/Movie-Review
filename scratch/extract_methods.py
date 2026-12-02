import re, os, glob

base_dir = r"C:\xampp\htdocs\COMP1841\coursework"

print("--- CONTROLLERS & METHODS ---")
for f in glob.glob(os.path.join(base_dir, "controllers", "*.php")):
    print(f"\n[{os.path.basename(f)}]")
    with open(f, "r", encoding="utf-8", errors="ignore") as fp:
        for line in fp:
            m = re.search(r"^\s*public\s+function\s+([a-zA-Z0-9_]+)\s*\((.*?)\)", line)
            if m:
                print(f"  - {m.group(1)}({m.group(2)})")

print("\n--- SERVICES ---")
for f in glob.glob(os.path.join(base_dir, "services", "*.php")):
    print(f"\n[{os.path.basename(f)}]")
    with open(f, "r", encoding="utf-8", errors="ignore") as fp:
        for line in fp:
            m = re.search(r"^\s*public\s+function\s+([a-zA-Z0-9_]+)\s*\((.*?)\)", line)
            if m:
                print(f"  - {m.group(1)}({m.group(2)})")
