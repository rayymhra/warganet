# WargaNet — Digital Neighborhood Information & Community Alert Platform

**Team Suryakanta** | **STACK 2026 (GDGoC ITB)** — *Case 2: Stronger Communities and Everyday Services*

WargaNet is a web-based neighborhood information and community alert platform designed to eliminate erratic public service schedules, fragmented WhatsApp group announcements, delayed local hazard awareness, and uncertainty around local micro-vendor (UMKM/PKL) availability.

---

## Key Features

1. **Real-Time Public Service Scheduling Hub**
   Centralized bulletin board allowing RT/RW administrators to create, update, and toggle live operational statuses (`Open`, `Delayed`, `Closed`) for routine services such as waste collection and Posyandu health sessions.
2. **AI-Powered Incident Triage & Emergency Alert System (EAS)**
   Residents submit local incident reports (e.g., localized flooding, power outages, fallen trees) which are forwarded via REST API to a local **Qwen2.5-3B** inference microservice. Reports classified as `Darurat` (Emergency)—alongside advisories from **BMKG** and **PLN**—trigger platform-wide alert banners and color-coded hazard zones on an interactive map.
3. **Status-First Micro-Enterprise & Vendor Directory**
   Displays live operational availability for local UMKM/PKL without draining vendors' phone batteries via continuous background GPS. Includes a lightweight **Poke** mechanism allowing residents to signal interest and vendors to reply with their current spot.

---

## System Architecture & Tech Stack

WargaNet uses a decoupled hybrid architecture separating standard transactional CRUD operations from AI inference workloads:

* **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5, Laravel Blade
* **Web Backend & Database:** PHP (Laravel), Eloquent ORM, MySQL
* **AI & Sandbox Microservice:** Python, FastAPI (`serverai.py`), local **Qwen2.5-3B** LLM (prompt-engineered 3-level triage: `Normal`, `Waspada`, `Darurat`)

---

## **Quick Overview**
<img src="./img/satu.png" width="100%" alt="Header Banner">
<img src="./img/dua.png" width="100%" alt="Header Banner">
<img src="./img/tiga.png" width="100%" alt="Header Banner">
<img src="./img/empat.png" width="100%" alt="Header Banner">
<img src="./img/lima.png" width="100%" alt="Header Banner">
<img src="./img/enam.png" width="100%" alt="Header Banner">

## Repository Structure

```text
warganet/
├── web-app/                  # Laravel web application (CRUD, dashboards, EAS map UI)
├── ai-microservice/          # Python FastAPI server & Qwen2.5-3B triage engine
│   ├── serverai.py           # Main FastAPI endpoint (/analisis)
│   └── sandbox_tests/        # Synthetic incident scenarios & benchmark scripts
└── docs/                     # Proposal, field research, diagrams, and demo assets
    ├── field-research/       # Survey summary (N=45) & anonymized interview notes
    ├── diagrams/             # System architecture & data flow diagrams
    └── demo/                 # UI screenshots & end-to-end walkthrough video
