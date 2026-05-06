import re
import os

css_file = r"c:\Users\Piyush Rai 2005\Desktop\Central Bank Website\PHP-Site\assets\css\style.css"

with open(css_file, "r", encoding="utf-8") as f:
    content = f.read()

# Font replacements
content = content.replace("'Inter', sans-serif", "Arial, sans-serif")
content = content.replace("'Orbitron', sans-serif", "Arial, sans-serif")

# Remove background-clip
content = re.sub(r"-webkit-background-clip:\s*text;", "", content)
content = re.sub(r"-webkit-text-fill-color:\s*transparent;", "", content)
content = re.sub(r"background-clip:\s*text;", "", content)

# Border-radius replacements
# Be careful not to replace 50% for circles if we want to keep some circles, but old school sites often have square icons.
content = re.sub(r"border-radius:\s*\d+px", "border-radius: 0px", content)
content = re.sub(r"border-radius:\s*50%", "border-radius: 0%", content)

# Remove backdrop-filter
content = re.sub(r"backdrop-filter:\s*blur\([^)]+\);", "", content)

# Gradients to solid colors
content = content.replace("background: linear-gradient(90deg,#003366,#00509e);", "background: #003366;")
content = content.replace("background: linear-gradient(135deg,#0066ff,#003cb3);", "background: #003366;")
content = content.replace("background: linear-gradient(135deg,#fff 0%,#4da6ff 60%,#00cfff 100%);", "color: #ffffff; background: none;")
content = content.replace("background: linear-gradient(135deg,#fff,#4da6ff);", "color: #ffffff; background: none;")
content = content.replace("background: linear-gradient(135deg,#0066ff,#00cfff);", "background: #004080;")
content = content.replace("background: linear-gradient(180deg,#0066ff,#00cfff,transparent);", "background: #003366;")

# Backgrounds
content = content.replace("background: rgba(7,11,20,.92);", "background: #001f4d;")
content = content.replace("background: rgba(12,20,40,.7);", "background: #051024;")
content = content.replace("background: rgba(12,20,40,.8);", "background: #051024;")
content = content.replace("background: rgba(12,20,40,.85);", "background: #051024;")
content = content.replace("background: rgba(12,20,40,.9);", "background: #051024;")
content = content.replace("background: rgba(4,8,18,.95);", "background: #001f4d;")
content = content.replace("background: rgba(10,16,30,.6);", "background: #051024;")

# Shadows
content = re.sub(r"box-shadow:\s*[^;]+;", "box-shadow: none;", content)

# Transitions
content = re.sub(r"transition:\s*[^;]+;", "", content)

# Borders
content = re.sub(r"border:\s*1px solid rgba\([^)]+\);", "border: 1px solid #1a335c;", content)
content = re.sub(r"border-color:\s*rgba\([^)]+\);", "border-color: #1a335c;", content)

# Hover states
content = re.sub(r"transform:\s*translateY\([^)]+\);", "", content)

with open(css_file, "w", encoding="utf-8") as f:
    f.write(content)

print("CSS updated successfully!")
