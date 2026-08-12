# 🖥️ PCnest (Experimental PC Parts Combiner)

> **Project Status:** 🚧 Highly Experimental / Barely Works  
> This is a proof-of-concept website built to allow users to browse and compare PC hardware components. It currently has several known bugs and is not production-ready.

🌐 **Live Demo / Hosted At:**  
**[https://nestushalat.wuaze.com/](https://nestushalat.wuaze.com/)**  
*(Hosted on InfinityFree's free hosting service)*

---

## 📝 Description

PCnest is a dynamic web application designed to help users visualize and compare computer components (CPU, GPU, RAM, Storage, etc.). The goal was to create an interactive dashboard where dropdown selections update dynamically via AJAX to query a database. 

**Current reality:** It functions as a basic proof-of-concept with core logic in place, but still suffers from styling glitches, broken path links, and partial database integration.

---

## 🛠️ Built With

*   **Frontend:** HTML5, CSS3, JavaScript (Vanilla)
*   **Styling:** Bootstrap 5, Custom CSS
*   **Backend:** PHP 7.4+
*   **Database:** MySQL (PDO)
*   **Interactivity:** AJAX (Fetch API) for dynamic product fetching

---

## ✨ Intended Features

- Browse PC components by category (CPU, GPU, Motherboard, etc.).
- Dynamically populate dropdown selectors based on user selection.
- Compare selected components side-by-side (Placeholder UI currently active).
- Homepage showcasing "Ready To Go" build sections.

---

## 🐞 Known Issues & Limitations

- **Inconsistent Styling:** CSS file paths may break depending on server configuration.
- **Image Assets:** Some placeholder images are missing or referenced incorrectly.
- **UI/UX Glitches:** The compare grid is mostly presentational; actual spec fetching is still under development.
- **Table Name Mismatch:** The "Case" table is named `computer_case` to avoid MySQL reserved keyword conflicts.
- **PHP Errors:** Depending on the host, some configuration errors (like missing `mysqli`/`pdo_mysql` extensions) might appear.

---

## 🚀 How to Run Locally

1.  **Clone the repository:**
    ```bash
    git clone https://github.com/MoonPflora/pcnest.git
