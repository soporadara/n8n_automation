# Official TYPHON / ImpossibleMachinery Blog Template Standard (Extracted from `blog_template.docx`)

> **Source Audited:** `blog_template.docx` (**84 published heavy-equipment articles**, avg **1,800–2,250 words**, **7–8 H2 sections**, **3 inline image slots**, **5–7 `Key takeaway:` callouts**, and **4–6 natural internal Pillar/Support/Product links** per post).  
> **Workflow:** Automation writes the full Pillar or Support article with **3 inline Image Slots**, each showing (1) the exact **AI Image Generation Prompt** and (2) the target **Image Hosting URL** (`https://img.miniexcavator.org/ebay/Blog/class{N}/{DDMon}/{Slug}-01.webp`). Once the image is generated and uploaded, drop the image right into the Google Doc / WordPress slot above its hosting link.

---

## 1. Pillar & Support Cluster Architecture

Every equipment line is published as an **Official Topic Cluster**:
- **1 Pillar Guide (`blog_role: "pillar"` · 1,800–2,300 words):** Comprehensive hub guide covering the full machine/category (e.g., *Complete Contractor Guide to the TYPHON TERROR XVII PRO Mini Excavator*). Links cleanly out to all **4 Support Blogs** + the main **Product / Store URL**.
- **4+ Support Articles (`blog_role: "support"` · 1,400–1,900 words each):** Focused technical/operational spokes (e.g., *Engine & Hydraulics*, *Boom Swing & Trenching*, *Trailer Sizing & Jobsite Safety*, *Maintenance Access & Track Tension*). Each Support blog links naturally inline back to:
  1. The **Pillar Guide** (within the first 3 intro paragraphs or first H2)
  2. **1–2 Sibling Support Blogs** (contextually inside body paragraphs)
  3. The **Target Product / Category Store URL** (1–2 natural anchor links, never spammy).

---

## 2. Exact Section-by-Section Anatomy (Matches `blog_template.docx`)

1. **`[Heading 1]` Clear, Search-Intent Title**  
   Practical, contractor-focused, zero hype (e.g., *"How Independent Boom Swing and a Hydraulic Thumb Improve Tight-Space Trenching on the TERROR XVII PRO"*).
2. **`[IMAGE 01 — HERO / FEATURED]` (Immediately under H1)**  
   - Hosting URL: `https://img.miniexcavator.org/ebay/Blog/class{N}/{DDMon}/{Slug}-01.webp`  
   - Exact AI Image Generation Prompt (16:9 photorealistic jobsite/studio hero matching the exact machine SKU — never wrong equipment category!).
3. **3-Paragraph Jobsite Introduction**  
   - Paragraph 1 opens on a real jobsite scene (*"Working in a tight corner of a jobsite..."*) and weaves in the primary product/category link naturally.  
   - Paragraphs 2–3 frame the mechanical/operational factors covered in the guide and link to the Pillar Guide (if Support) or Support Guides (if Pillar).
4. **6–7 `[Heading 2]` Technical Sections**  
   - Each H2 opens with 2–3 practical, plain-English contractor paragraphs (no fluff, no buzzwords).  
   - Include structured `Bold Label: concise explanation` lines where comparing specs or behaviors (e.g., `Independent Side Control: ...`, `Hydraulic Oil Cooler: ...`).  
   - **End EVERY H2 section with a bold `Key takeaway:` line** summarizing the core engineering or safety takeaway in 1 crisp sentence.  
   - **`[IMAGE 02 — IN-USE / OPERATION]`** placed directly under **H2 #2** (with Hosting URL `...-02.webp` + exact Image Generation Prompt).  
   - **`[IMAGE 03 — DETAIL / MECHANISM / SERVICE]`** placed directly under **H2 #5** (with Hosting URL `...-03.webp` + exact Image Generation Prompt).  
   - Include at least one concrete **Real-World Contractor Scenario** paragraph (`"Consider a plumbing contractor..."` / `"Consider a municipal parks department..."`) in the final H2 before Conclusion.
5. **`[Heading 2] Conclusion`**  
   - 1–2 thorough synthesis paragraphs recapping the real-world jobsite mechanics, safety principles, and buyer decision checklist.
6. **`[Heading 2] Frequently Asked Questions`**  
   - 4–5 direct contractor questions (`Question?`) each followed by a thorough 3–5 sentence practical answer (also encoded in `FAQPage` JSON-LD for invisible SEO/AEO).
