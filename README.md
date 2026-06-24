# EduScan — Face Recognition Attendance System
## Setup Guide

### Stack
- **Frontend**: HTML5 + CSS3 + JavaScript + face-api.js (browser face recognition)
- **Backend**: PHP 7.4+ with PDO
- **Primary DB**: MySQL (student records + attendance)
- **Secondary DB**: XML (attendance log mirror for portability/export)
- **Photo Storage**: `uploads/faces/` directory

---

## Quick Setup (XAMPP)

### 1. Copy Project
```
Copy eduscan/ → C:/xampp/htdocs/eduscan/
```

### 2. Create MySQL Database
Open phpMyAdmin → New Database → name it `eduscan` → Import `schema.sql`

**OR** run in terminal:
```bash
mysql -u root -p < schema.sql
```

### 3. Configure DB Connection
Edit `php/db_config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'eduscan');
define('DB_USER', 'root');      // your MySQL username
define('DB_PASS', '');          // your MySQL password
```

### 4. Set Folder Permissions
```bash
chmod 755 uploads/faces/
chmod 755 xml/
```

### 5. Open in Browser
```
http://localhost/eduscan/index.html       ← Face Scanner
http://localhost/eduscan/admin.php        ← Admin Panel
```

> ⚠️ Must run on **localhost** or **HTTPS** — browsers block camera on plain HTTP (e.g. http://192.168.x.x won't work for camera)

---

## How Face Recognition Works

face-api.js runs **entirely in the browser** — no cloud, no external API.

1. On page load, it downloads 3 neural network models (~7MB total) from jsDelivr CDN
2. It loads all registered student photos from `uploads/faces/`
3. For each photo it computes a **128-dimension face descriptor** (a numeric fingerprint)
4. When you click **Capture & Match**, it computes the descriptor of the live webcam frame
5. It uses **Euclidean distance** to find the closest match (threshold: 0.55)
6. Confidence % = `(1 - distance) × 100`

### Photo Tips for Best Recognition
- Use a **clear, front-facing** photo
- Good even lighting — avoid harsh shadows
- Face should take up 30–60% of the photo
- No sunglasses or face coverings
- JPG or PNG, minimum 200×200px

---

## Directory Structure

```
eduscan/
├── index.html              ← Face scanner (main page)
├── admin.php               ← Admin panel
├── schema.sql              ← MySQL schema + sample data
├── README.md
├── php/
│   ├── db_config.php       ← MySQL connection + auto table setup
│   ├── xml_helper.php      ← XML attendance log layer
│   ├── add_student.php     ← Register student (MySQL + photo upload)
│   ├── get_face_descriptors.php ← Student list for face-api.js
│   ├── scan_attendance.php ← Mark present (MySQL + XML sync)
│   ├── get_students.php    ← Student records list
│   ├── update_student.php  ← Edit student
│   ├── delete_student.php  ← Delete student + photo file
│   ├── get_active_day.php  ← Current session info
│   ├── get_today_log.php   ← Today's scans
│   ├── get_stats.php       ← Dashboard numbers
│   ├── get_attendance.php  ← Attendance report (filtered)
│   ├── get_day_history.php ← All days summary
│   ├── start_new_day.php   ← New attendance session
│   └── export_attendance.php ← CSV export
├── xml/
│   ├── attendance_log.xml  ← XML mirror of attendance records
│   └── days_log.xml        ← XML mirror of day sessions
├── uploads/
│   └── faces/              ← Student face photos (SID_face.jpg)
```

---

## How to Use

### Admin Panel (`admin.php`)

#### Step 1 — Start a Day
Go to **Day Management** → Click **Start New Day**
This creates a new attendance session. Students start as Absent.

#### Step 2 — Add Students
Go to **Add Student** → Fill form → Upload a **clear face photo** → Save
The system assigns a unique SID (e.g. S10042).

#### Step 3 — Open Scanner
Go to `index.html` or click **Open Scanner** from admin.

### Scanner Page (`index.html`)

1. Click **▶ Start Camera** — allow camera permission
2. Student looks at camera
3. Click **📸 Capture & Match**
4. System shows match confidence + student ID card
5. Attendance marked automatically in MySQL + XML
6. Click **↺ Next Student** to scan next person

### Attendance Reports
- Admin → **View Attendance** → filter by Course / Semester / Today / All
- Export to **CSV** for Excel

---

## Data Storage

### MySQL (Primary)
| Table | Purpose |
|-------|---------|
| `students` | All student info + photo filename |
| `days` | Attendance sessions (one per day) |
| `attendance` | Scan records (sid + day_id + timestamp) |

### XML (Mirror/Log)
| File | Purpose |
|------|---------|
| `xml/attendance_log.xml` | Mirror of attendance table |
| `xml/days_log.xml` | Mirror of days table |

XML is automatically synced after every scan and every new day start.

---

## Troubleshooting

**"Camera not accessible"**
→ Use `http://localhost/...` not an IP address
→ Check browser camera permission (click 🔒 in address bar)
→ Close other apps using the camera

**"No student faces loaded"**
→ Make sure students have photos uploaded
→ Photos must be in `uploads/faces/` folder
→ Check browser console for errors (F12)

**Models loading slowly**
→ First load downloads ~7MB of model files from CDN
→ They cache in browser — second load is instant

**Low confidence / wrong match**
→ Re-upload a better photo (clear, front-facing, good light)
→ Lower the threshold in `index.html`: change `0.55` to `0.6` (less strict)

**DB connection error**
→ Check `php/db_config.php` credentials
→ Make sure MySQL is running (check XAMPP control panel)
→ Import `schema.sql` if tables don't exist

**PHP errors**
→ Check PHP error log
→ Ensure `uploads/faces/` is writable: `chmod 755 uploads/faces/`
