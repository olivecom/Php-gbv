# GBV Reporting Platform - Sierra Leone

A secure, accessible, and scalable Gender-Based Violence (GBV) reporting web application designed for survivors and advocates in Sierra Leone. This platform supports multilingual interaction, offline reporting, and prioritized survivor safety.

## 🚀 Tech Stack

| Component | Technology | Purpose |
| :--- | :--- | :--- |
| **Frontend** | PHP, HTML5, Vanilla CSS | Core interface and templating |
| **Persistence** | MySQL | Server-side report and admin storage |
| **Offline** | Service Worker, IndexedDB | PWA capabilities and local report queuing |
| **I18n** | JavaScript (Custom System) | Multi-language support and persistence |
| **Security** | PHP (PDO), Encryption | Secure DB interaction and data protection |

---

## 🛠 Core Features

### 1. Offline & PWA Capabilities
The platform is built as a Progressive Web App (PWA) to ensure functionality in areas with low or no connectivity.
- **Asset Caching**: Managed by `public/serviceWorker.js`, which caches core HTML, CSS, and JS files. This allows the UI to load even without an active internet connection.
- **Local Persistence (IndexedDB)**: If a user submits a report while offline, `public/js/app.js` catches the failure and stores the report locally in an IndexedDB database (`gbv_db`).
- **Auto-Synchronization**: The system monitors the `online` event. Once connectivity is restored, the application automatically attempts to "sync" and upload any queued reports to the server.

### 2. Anonymity & Safety Protocols
Survivor safety is the highest priority. The platform includes several features to minimize risk:
- **Anonymous Reporting**: All personal identification fields (Name, Contact Info) are optional. Users can report incidents without revealing their identity.
- **Quick Exit**: A persistent "Quick Exit" button is available in the footer. Clicking this immediately redirects the user to Google, allowing them to quickly hide the site if someone is approaching.
- **Secure Handling**: Input is sanitized using server-side functions (`includes/functions.php`) and prepared statements to prevent injection and ensure data integrity.

### 3. Multilingual Support (I18n)
To reach a wide audience, the platform supports multiple local languages.
- **Translation Engine**: Managed by `public/js/lang.js`. It uses `data-i18n` attributes on HTML elements to dynamically swap text content without page reloads.
- **Supported Languages**: English, Krio (Full), Mende (Stub), and Temne (Stub).
- **Session Persistence**: The user's language choice is saved in `localStorage`. This choice is applied across the entire site and survives browser restarts, ensuring a consistent user experience.

---

## 📂 Project Structure

- **`/public`**: User-facing application code.
  - `js/lang.js`: Localization logic and dictionary.
  - `js/app.js`: Service worker registration and offline sync.
  - `report.php`: Secure reporting interface.
  - `emergency.php`: Emergency contacts and safety planning.
- **`/admin`**: Secure dashboard for authorized responders.
- **`/includes`**: Shared components (Database, Header, Footer).
- **`/sql`**: Database schema and initial setup files.

---

## ⚙️ Setup & Installation

1. **Database**: Import `sql/db.sql` into your MySQL server.
2. **Configuration**: Edit `includes/db_connect.php` with your database credentials.
3. **Web Server**: Serve the root directory through a PHP server (e.g., Apache/XAMPP).
4. **PWA**: Access the site over HTTPS (or localhost) to enable Service Worker functionality.
