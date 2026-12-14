/**
 * Punjab Tianjin University of Technology (PTUT)
 * Library Management System - Standalone Interactive Node.js Engine
 * Project #101: Software Development / Database Management
 * Professor: Dr. Zaigham Mushtaq | Student: Muhammad Arshad (24-ST-072)
 */

const http = require('http');
const fs = require('fs');
const path = require('path');
const url = require('url');

const PORT = process.env.PORT || 8080;
const BASE_DIR = __dirname;
const DB_FILE = path.join(BASE_DIR, 'database', 'live_state.json');

const initialDatabase = {
    settings: {
        university_name: 'Punjab Tianjin University of Technology (PTUT)',
        department_name: 'Department of Software Engineering Technology',
        course_name: 'Project 1 (Lab)',
        instructor_name: 'Dr. Zaigham Mushtaq',
        student_name: 'Muhammad Arshad (24-ST-072)',
        fine_per_day: 10.00,
        max_issue_days: 14,
        max_books_per_student: 3
    },
    admins: [
        { id: 1, full_name: 'Dr. Zaigham Mushtaq', username: 'admin', email: 'zaigham@ptut.edu.pk', role: 'Admin' },
        { id: 2, full_name: 'Muhammad Arshad', username: 'librarian', email: 'arshad.24st072@ptut.edu.pk', role: 'Librarian' }
    ],
    categories: [
        { id: 1, name: 'Software Engineering', code: 'CS-SE', description: 'Software development processes, agile, testing, patterns' },
        { id: 2, name: 'Database Management', code: 'CS-DB', description: 'Relational databases, SQL, NoSQL, query optimization' },
        { id: 3, name: 'Artificial Intelligence', code: 'CS-AI', description: 'Machine learning, autonomous agents, neural architectures' },
        { id: 4, name: 'Computer Networks', code: 'CS-NET', description: 'Protocols, TCP/IP, network routing, lab architectures' },
        { id: 5, name: 'Web Technologies', code: 'CS-WEB', description: 'Full stack development, HTML5, CSS3, modern JavaScript, PHP' },
        { id: 6, name: 'Data Structures & Algorithms', code: 'CS-DSA', description: 'Algorithm design, asymptotic analysis, binary trees, graphs' },
        { id: 7, name: 'Operating Systems', code: 'CS-OS', description: 'Process scheduling, concurrency, virtual memory, filesystems' }
    ],
    books: [
        { id: 1, isbn: '978-0132350884', title: 'Clean Code: A Handbook of Agile Software Craftsmanship', author: 'Robert C. Martin', category_id: 1, publisher: 'Prentice Hall', publication_year: 2008, edition: '1st Edition', total_copies: 5, available_copies: 4, shelf_no: 'Shelf-SE-1', rack_no: 'Rack-01', description: 'Essential principles, patterns, and best practices for writing maintainable software.' },
        { id: 2, isbn: '978-0078022159', title: 'Database System Concepts', author: 'Abraham Silberschatz, Henry F. Korth', category_id: 2, publisher: 'McGraw-Hill', publication_year: 2019, edition: '7th Edition', total_copies: 6, available_copies: 4, shelf_no: 'Shelf-DB-1', rack_no: 'Rack-02', description: 'Comprehensive reference textbook on relational database design, SQL, and indexing.' },
        { id: 3, isbn: '978-0134610993', title: 'Artificial Intelligence: A Modern Approach', author: 'Stuart Russell, Peter Norvig', category_id: 3, publisher: 'Pearson', publication_year: 2020, edition: '4th Edition', total_copies: 4, available_copies: 3, shelf_no: 'Shelf-AI-1', rack_no: 'Rack-03', description: 'Authoritative foundational textbook on intelligent agents and modern AI architectures.' },
        { id: 4, isbn: '978-0133594140', title: 'Computer Networking: A Top-Down Approach', author: 'James F. Kurose, Keith W. Ross', category_id: 4, publisher: 'Pearson', publication_year: 2021, edition: '8th Edition', total_copies: 5, available_copies: 5, shelf_no: 'Shelf-NET-1', rack_no: 'Rack-04', description: 'Layered computer network principles focusing on the Internet and network layers.' },
        { id: 5, isbn: '978-0262033848', title: 'Introduction to Algorithms (CLRS)', author: 'Thomas H. Cormen, Charles E. Leiserson', category_id: 6, publisher: 'MIT Press', publication_year: 2022, edition: '4th Edition', total_copies: 5, available_copies: 3, shelf_no: 'Shelf-DSA-1', rack_no: 'Rack-05', description: 'Comprehensive reference covering broad range of algorithms in depth, yet readable.' },
        { id: 6, isbn: '978-0133591620', title: 'Modern Operating Systems', author: 'Andrew S. Tanenbaum, Herbert Bos', category_id: 7, publisher: 'Pearson', publication_year: 2014, edition: '4th Edition', total_copies: 4, available_copies: 4, shelf_no: 'Shelf-OS-1', rack_no: 'Rack-06', description: 'In-depth coverage of contemporary operating systems, process management, and threads.' },
        { id: 7, isbn: '978-1491950296', title: 'Learning PHP, MySQL & JavaScript', author: 'Robin Nixon', category_id: 5, publisher: 'O\'Reilly Media', publication_year: 2021, edition: '6th Edition', total_copies: 7, available_copies: 5, shelf_no: 'Shelf-WEB-1', rack_no: 'Rack-07', description: 'Step-by-step practical guide to dynamic database-driven web application engineering.' },
        { id: 8, isbn: '978-0201633610', title: 'Design Patterns: Elements of Reusable Object-Oriented Software', author: 'Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides', category_id: 1, publisher: 'Addison-Wesley', publication_year: 1994, edition: '1st Edition', total_copies: 4, available_copies: 3, shelf_no: 'Shelf-SE-2', rack_no: 'Rack-01', description: 'The foundational Gang of Four classic on 23 reusable software design patterns.' }
    ],
    students: [
        { id: 1, roll_no: '24-ST-072', full_name: 'Muhammad Arshad', email: 'arshad.24st072@ptut.edu.pk', phone: '+92 300 1234567', department: 'Software Engineering Technology', semester: '5th Semester', session: '2022-2026', status: 'Active', max_books_allowed: 3 },
        { id: 2, roll_no: '24-ST-015', full_name: 'Hamza Tariq', email: 'hamza.tariq@ptut.edu.pk', phone: '+92 301 9876543', department: 'Software Engineering Technology', semester: '5th Semester', session: '2022-2026', status: 'Active', max_books_allowed: 3 },
        { id: 3, roll_no: '24-ST-028', full_name: 'Fatima Noor', email: 'fatima.noor@ptut.edu.pk', phone: '+92 302 4567890', department: 'Software Engineering Technology', semester: '5th Semester', session: '2022-2026', status: 'Active', max_books_allowed: 3 },
        { id: 4, roll_no: '24-ST-041', full_name: 'Bilal Ahmed', email: 'bilal.ahmed@ptut.edu.pk', phone: '+92 303 1122334', department: 'Software Engineering Technology', semester: '5th Semester', session: '2022-2026', status: 'Active', max_books_allowed: 3 },
        { id: 5, roll_no: '24-ST-059', full_name: 'Zainab Bibi', email: 'zainab.bibi@ptut.edu.pk', phone: '+92 304 9988776', department: 'Software Engineering Technology', semester: '5th Semester', session: '2022-2026', status: 'Active', max_books_allowed: 3 }
    ],
    book_issues: [
        { id: 1, issue_code: 'ISS-2026-001', book_id: 1, student_id: 1, issue_date: '2026-11-14', due_date: '2026-11-28', return_date: null, status: 'Issued', fine_amount: 0.00, fine_status: 'None', notes: 'Semester Project reference' },
        { id: 2, issue_code: 'ISS-2026-002', book_id: 2, student_id: 2, issue_date: '2026-10-30', due_date: '2026-11-13', return_date: null, status: 'Overdue', fine_amount: 60.00, fine_status: 'Unpaid', notes: 'Overdue by 6 days' },
        { id: 3, issue_code: 'ISS-2026-003', book_id: 5, student_id: 3, issue_date: '2026-11-01', due_date: '2026-11-15', return_date: '2026-11-18', status: 'Returned', fine_amount: 30.00, fine_status: 'Paid', notes: 'Returned with 3 days delay, fine collected' },
        { id: 4, issue_code: 'ISS-2026-004', book_id: 7, student_id: 1, issue_date: '2026-11-17', due_date: '2026-12-01', return_date: null, status: 'Issued', fine_amount: 0.00, fine_status: 'None', notes: 'Full-stack PHP lab reference' }
    ],
    activity_logs: [
        { id: 1, user_name: 'System', action_type: 'INITIALIZATION', description: 'Database schema and default parameters configured for PTUT', created_at: '2026-11-19 09:00:00' },
        { id: 2, user_name: 'Dr. Zaigham Mushtaq', action_type: 'BOOK_ADD', description: 'Added new book: Clean Code by Robert C. Martin', created_at: '2026-11-19 10:15:00' },
        { id: 3, user_name: 'Muhammad Arshad', action_type: 'BOOK_ISSUE', description: 'Issued book #1 to student 24-ST-072 (Muhammad Arshad)', created_at: '2026-11-19 11:30:00' }
    ]
};

let db = initialDatabase;
try {
    if (fs.existsSync(DB_FILE)) {
        db = JSON.parse(fs.readFileSync(DB_FILE, 'utf8'));
    } else {
        fs.writeFileSync(DB_FILE, JSON.stringify(db, null, 2));
    }
} catch (e) {
    db = initialDatabase;
}

function saveDb() {
    try {
        fs.writeFileSync(DB_FILE, JSON.stringify(db, null, 2));
    } catch (e) {}
}

const MIME_TYPES = {
    '.html': 'text/html',
    '.css': 'text/css',
    '.js': 'application/javascript',
    '.json': 'application/json',
    '.svg': 'image/svg+xml',
    '.png': 'image/png',
    '.jpg': 'image/jpeg',
    '.sql': 'text/plain',
    '.md': 'text/plain'
};

function parseBody(req) {
    return new Promise((resolve) => {
        let body = '';
        req.on('data', chunk => body += chunk.toString());
        req.on('end', () => {
            const params = new URLSearchParams(body);
            const data = {};
            for (const [key, value] of params.entries()) {
                data[key] = value;
            }
            resolve(data);
        });
    });
}

const server = http.createServer(async (req, res) => {
    const parsedUrl = new URL(req.url, `http://${req.headers.host || 'localhost'}`);
    let pathname = parsedUrl.pathname;
    const query = Object.fromEntries(parsedUrl.searchParams);

    // Static Assets
    if (pathname.startsWith('/assets/') || pathname.startsWith('/database/') || pathname.startsWith('/docs/')) {
        const filePath = path.join(BASE_DIR, pathname);
        if (fs.existsSync(filePath) && fs.statSync(filePath).isFile()) {
            const ext = path.extname(filePath).toLowerCase();
            res.writeHead(200, { 'Content-Type': MIME_TYPES[ext] || 'application/octet-stream' });
            fs.createReadStream(filePath).pipe(res);
            return;
        }
    }

    // JSON API routes
    if (pathname === '/api/search_books.php' || pathname === '/api/books') {
        const q = (query.q || '').toLowerCase();
        const results = db.books.filter(b => 
            b.title.toLowerCase().includes(q) || 
            b.author.toLowerCase().includes(q) || 
            b.isbn.toLowerCase().includes(q)
        );
        res.writeHead(200, { 'Content-Type': 'application/json' });
        res.end(JSON.stringify(results));
        return;
    }

    if (pathname === '/api/search_students.php' || pathname === '/api/students') {
        const q = (query.q || '').toLowerCase();
        const results = db.students.filter(s => 
            s.roll_no.toLowerCase().includes(q) || 
            s.full_name.toLowerCase().includes(q) || 
            s.email.toLowerCase().includes(q)
        );
        res.writeHead(200, { 'Content-Type': 'application/json' });
        res.end(JSON.stringify(results));
        return;
    }

    // Handle POST Actions
    if (req.method === 'POST') {
        const postData = await parseBody(req);

        // Add Book
        if (pathname === '/book_add.php') {
            const newBook = {
                id: (db.books.length ? Math.max(...db.books.map(b => b.id)) : 0) + 1,
                isbn: postData.isbn || `978-013-${Date.now().toString().slice(-6)}-1`,
                title: postData.title || 'Untitled Book',
                author: postData.author || 'Unknown Author',
                category_id: parseInt(postData.category_id) || 1,
                publisher: postData.publisher || 'Academic Press',
                publication_year: parseInt(postData.publication_year) || 2024,
                edition: postData.edition || '1st Edition',
                total_copies: parseInt(postData.total_copies) || 3,
                available_copies: parseInt(postData.total_copies) || 3,
                shelf_no: postData.shelf_no || 'Shelf-1',
                rack_no: postData.rack_no || 'Rack-01',
                description: postData.description || ''
            };
            db.books.push(newBook);
            db.activity_logs.unshift({
                id: Date.now(),
                user_name: 'Dr. Zaigham Mushtaq',
                action_type: 'BOOK_ADD',
                description: `Added new book: ${newBook.title} (${newBook.isbn})`,
                created_at: new Date().toISOString().replace('T', ' ').substring(0, 19)
            });
            saveDb();
            res.writeHead(302, { Location: '/books.php' });
            res.end();
            return;
        }

        // Add Student
        if (pathname === '/student_add.php') {
            const newStudent = {
                id: (db.students.length ? Math.max(...db.students.map(s => s.id)) : 0) + 1,
                roll_no: postData.roll_no || '24-ST-999',
                full_name: postData.full_name || 'Student Name',
                email: postData.email || 'student@ptut.edu.pk',
                phone: postData.phone || '+92 300 0000000',
                department: postData.department || 'Software Engineering Technology',
                semester: postData.semester || '5th Semester',
                session: postData.session || '2022-2026',
                status: postData.status || 'Active',
                max_books_allowed: parseInt(postData.max_books_allowed) || 3
            };
            db.students.push(newStudent);
            saveDb();
            res.writeHead(302, { Location: '/students.php' });
            res.end();
            return;
        }

        // Issue Book
        if (pathname === '/issue_book.php') {
            const studentId = parseInt(postData.student_id);
            const bookId = parseInt(postData.book_id);
            const book = db.books.find(b => b.id === bookId);
            const student = db.students.find(s => s.id === studentId);

            if (book && book.available_copies > 0 && student) {
                book.available_copies -= 1;
                const newIssue = {
                    id: (db.book_issues.length ? Math.max(...db.book_issues.map(i => i.id)) : 0) + 1,
                    issue_code: `ISS-${new Date().getFullYear()}-${Math.floor(10000 + Math.random() * 90000)}`,
                    book_id: bookId,
                    student_id: studentId,
                    issue_date: postData.issue_date || new Date().toISOString().split('T')[0],
                    due_date: postData.due_date || new Date(Date.now() + 14 * 86400000).toISOString().split('T')[0],
                    return_date: null,
                    status: 'Issued',
                    fine_amount: 0.00,
                    fine_status: 'None',
                    notes: postData.notes || ''
                };
                db.book_issues.unshift(newIssue);
                saveDb();
            }
            res.writeHead(302, { Location: '/issued_books.php' });
            res.end();
            return;
        }

        // Return Book
        if (pathname === '/return_book.php') {
            const issueId = parseInt(postData.issue_id);
            const issue = db.book_issues.find(i => i.id === issueId);
            if (issue && issue.status !== 'Returned') {
                issue.status = 'Returned';
                issue.return_date = postData.return_date || new Date().toISOString().split('T')[0];
                issue.fine_amount = parseFloat(postData.fine_amount) || 0.00;
                issue.fine_status = postData.fine_status || 'Paid';
                const book = db.books.find(b => b.id === issue.book_id);
                if (book) book.available_copies += 1;
                saveDb();
            }
            res.writeHead(302, { Location: '/issued_books.php' });
            res.end();
            return;
        }

        // Settle Fine
        if (pathname === '/fines.php') {
            const issueId = parseInt(postData.issue_id);
            const issue = db.book_issues.find(i => i.id === issueId);
            if (issue) {
                issue.fine_status = postData.action_status || 'Paid';
                saveDb();
            }
            res.writeHead(302, { Location: '/fines.php' });
            res.end();
            return;
        }

        // Settings update
        if (pathname === '/settings.php') {
            if (postData.university_name) db.settings.university_name = postData.university_name;
            if (postData.instructor_name) db.settings.instructor_name = postData.instructor_name;
            if (postData.fine_per_day) db.settings.fine_per_day = parseFloat(postData.fine_per_day);
            saveDb();
            res.writeHead(302, { Location: '/settings.php' });
            res.end();
            return;
        }
    }

    // Handle GET actions (Delete)
    if (pathname === '/book_delete.php' && query.id) {
        const id = parseInt(query.id);
        db.books = db.books.filter(b => b.id !== id);
        saveDb();
        res.writeHead(302, { Location: '/books.php' });
        res.end();
        return;
    }

    if (pathname === '/student_delete.php' && query.id) {
        const id = parseInt(query.id);
        db.students = db.students.filter(s => s.id !== id);
        saveDb();
        res.writeHead(302, { Location: '/students.php' });
        res.end();
        return;
    }

    // Default route
    if (pathname === '/' || pathname === '/index.html') {
        pathname = '/index.php';
    }

    // Render Page
    const html = renderFullPage(pathname, query, db);
    res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
    res.end(html);
});

function renderFullPage(route, query, data) {
    const totalBooks = data.books.length;
    const totalCopies = data.books.reduce((sum, b) => sum + b.total_copies, 0);
    const availableCopies = data.books.reduce((sum, b) => sum + b.available_copies, 0);
    const activeIssued = data.book_issues.filter(i => i.status === 'Issued' || i.status === 'Overdue').length;
    const overdueCount = data.book_issues.filter(i => i.status === 'Overdue').length;
    const totalStudents = data.students.length;
    const unpaidFines = data.book_issues.filter(i => i.fine_status === 'Unpaid').reduce((sum, i) => sum + (parseFloat(i.fine_amount) || 0), 0);

    // Navigation Shell
    function wrapApp(title, content) {
        return `<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>${title} - PTUT Library Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
</head>
<body>
<div class="app-wrapper">
    <!-- Sidebar -->
    <aside class="app-sidebar">
        <a href="/dashboard.php" class="sidebar-brand">
            <img src="/assets/images/ptut-logo.svg" alt="PTUT Logo">
            <div class="sidebar-brand-text">
                <h6>PTUT Library</h6>
                <span>Software Eng. Tech</span>
            </div>
        </a>

        <div class="sidebar-nav">
            <div class="nav-section-title">Core Management</div>
            <a href="/dashboard.php" class="nav-link ${route === '/dashboard.php' ? 'active' : ''}">
                <i class="fas fa-chart-pie"></i><span>Dashboard</span>
            </a>
            <a href="/books.php" class="nav-link ${['/books.php', '/book_add.php', '/book_edit.php'].includes(route) ? 'active' : ''}">
                <i class="fas fa-book"></i><span>Books Inventory</span>
            </a>
            <a href="/categories.php" class="nav-link ${route === '/categories.php' ? 'active' : ''}">
                <i class="fas fa-tags"></i><span>Categories</span>
            </a>
            <a href="/students.php" class="nav-link ${['/students.php', '/student_add.php', '/student_edit.php'].includes(route) ? 'active' : ''}">
                <i class="fas fa-user-graduate"></i><span>Students / Members</span>
            </a>

            <div class="nav-section-title mt-3">Circulation Operations</div>
            <a href="/issue_book.php" class="nav-link ${route === '/issue_book.php' ? 'active' : ''}">
                <i class="fas fa-arrow-circle-up"></i><span>Issue Book</span>
            </a>
            <a href="/return_book.php" class="nav-link ${route === '/return_book.php' ? 'active' : ''}">
                <i class="fas fa-arrow-circle-down"></i><span>Return Book</span>
            </a>
            <a href="/issued_books.php" class="nav-link ${route === '/issued_books.php' ? 'active' : ''}">
                <i class="fas fa-clipboard-list"></i><span>Circulation Records</span>
            </a>
            <a href="/fines.php" class="nav-link ${route === '/fines.php' ? 'active' : ''}">
                <i class="fas fa-receipt"></i><span>Overdue & Fines</span>
            </a>

            <div class="nav-section-title mt-3">Reports & System</div>
            <a href="/reports.php" class="nav-link ${route === '/reports.php' ? 'active' : ''}">
                <i class="fas fa-file-alt"></i><span>Analytics & Reports</span>
            </a>
            <a href="/settings.php" class="nav-link ${route === '/settings.php' ? 'active' : ''}">
                <i class="fas fa-cog"></i><span>System Settings</span>
            </a>
            <a href="/system_docs.php" class="nav-link ${route === '/system_docs.php' ? 'active' : ''}">
                <i class="fas fa-sitemap"></i><span>ER Diagram & Roadmap</span>
            </a>
        </div>

        <div class="sidebar-footer">
            <div class="d-flex align-items-center justify-content-between">
                <div class="small">
                    <div class="fw-bold text-dark">Muhammad Arshad</div>
                    <div class="text-muted" style="font-size: 0.72rem;">Roll: 24-ST-072</div>
                </div>
                <a href="/login.php" class="btn btn-sm btn-outline-danger p-1 px-2" title="Sign Out">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>
    </aside>

    <!-- Main Workspace -->
    <div class="app-main">
        <header class="app-topbar">
            <div class="topbar-left">
                <div class="d-none d-md-flex university-pill">
                    <span class="dot"></span>
                    <span>Punjab Tianjin University of Technology (PTUT)</span>
                    <span class="text-muted fw-normal">| Dept of Software Engineering</span>
                </div>
            </div>
            <div class="topbar-right">
                <button type="button" class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#aiCopilotModal">
                    <i class="fas fa-robot text-primary"></i> <span class="d-none d-sm-inline">AI Copilot</span>
                </button>
                <a href="/index.php" class="btn btn-sm btn-light-custom">
                    <i class="fas fa-external-link-alt me-1 text-primary"></i> Public Catalog
                </a>
                <div class="d-flex align-items-center gap-2">
                    <img src="/assets/images/default-avatar.svg" alt="Avatar" width="30" height="30" class="rounded-circle border">
                    <span class="small fw-bold text-dark d-none d-sm-inline">Dr. Zaigham Mushtaq</span>
                    <span class="badge bg-primary-subtle text-primary border rounded-pill">Professor</span>
                </div>
            </div>
        </header>

        <main class="content-body">
            ${content}
        </main>

        <footer class="py-3 px-4 bg-white border-top text-muted small mt-auto">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                <div><strong>Punjab Tianjin University of Technology (PTUT)</strong> &bull; Department of Software Engineering Technology</div>
                <div>Project 1 (Lab) &bull; Professor: <strong>Dr. Zaigham Mushtaq</strong> &bull; Student: <strong>Muhammad Arshad (24-ST-072)</strong></div>
            </div>
        </footer>
    </div>
</div>
<!-- Modal: PTUT Library AI Copilot -->
<div class="modal fade" id="aiCopilotModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow-lg border-0 rounded-4">
            <div class="modal-header bg-primary text-white rounded-top-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-robot fs-4"></i>
                    <div>
                        <h5 class="modal-title fw-bold mb-0">PTUT AI Library Copilot</h5>
                        <small class="text-white-50">Project #101 &bull; Category: AI Copilots & Autonomous Agents</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-info border-info-subtle small d-flex align-items-center mb-3">
                    <i class="fas fa-info-circle me-2 fs-5"></i>
                    <div>
                        Ask questions about available textbooks, software engineering courses, shelf locations, or overdue fine policies.
                    </div>
                </div>

                <div id="aiChatBox" class="border rounded-3 p-3 bg-light mb-3" style="height: 260px; overflow-y: auto; font-size: 0.9rem;">
                    <div class="d-flex align-items-start gap-2 mb-2">
                        <span class="badge bg-primary p-2 rounded-circle"><i class="fas fa-robot"></i></span>
                        <div class="bg-white p-2 px-3 rounded-3 shadow-sm border">
                            Hello! I am your <strong>PTUT Library AI Copilot</strong>. How can I help you today?
                            <ul class="mb-1 mt-1 ps-3 text-muted small">
                                <li><em>"Recommend books for 5th semester Software Engineering"</em></li>
                                <li><em>"What is the library fine policy for late returns?"</em></li>
                                <li><em>"Where are the Database and Algorithm books located?"</em></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="input-group">
                    <input type="text" id="aiUserInput" class="form-control" placeholder="Ask AI Copilot anything about the library..." onkeydown="if(event.key==='Enter') sendAiQuery()">
                    <button class="btn btn-primary" type="button" onclick="sendAiQuery()">
                        <i class="fas fa-paper-plane me-1"></i> Ask AI
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/main.js"></script>
<script src="/assets/js/chart-init.js"></script>
</body>
</html>`;
    }

    // 1. PUBLIC OPAC / CATALOG (/index.php)
    if (route === '/index.php') {
        const q = (query.q || '').toLowerCase();
        const cat = query.category;
        const filteredBooks = data.books.filter(b => {
            const matchQ = !q || b.title.toLowerCase().includes(q) || b.author.toLowerCase().includes(q) || b.isbn.toLowerCase().includes(q);
            const matchCat = !cat || b.category_id == cat;
            return matchQ && matchCat;
        });

        const checkRoll = (query.check_roll_no || '').trim();
        const studentInfo = checkRoll ? data.students.find(s => s.roll_no.toLowerCase() === checkRoll.toLowerCase()) : null;
        const studentLoans = studentInfo ? data.book_issues.filter(i => i.student_id === studentInfo.id && i.status !== 'Returned') : [];

        return `<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PTUT Library - Online Public Access Catalog</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="bg-body">
<nav class="p-3 bg-white border-bottom d-flex justify-content-between align-items-center flex-wrap px-4">
    <div class="d-flex align-items-center gap-3">
        <img src="/assets/images/ptut-logo.svg" alt="PTUT Logo" width="46" height="46">
        <div>
            <h6 class="mb-0 fw-bold text-dark">Punjab Tianjin University of Technology</h6>
            <small class="text-muted">Library Management System &bull; Dept of Software Engineering Technology</small>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="#check-loans" class="btn btn-sm btn-light-custom"><i class="fas fa-id-badge text-primary me-1"></i> Check My Borrowed Books</a>
        <a href="/login.php" class="btn btn-sm btn-primary-custom"><i class="fas fa-lock me-1"></i> Staff / Librarian Sign In</a>
    </div>
</nav>

<div class="hero-banner text-center py-5">
    <div class="container">
        <span class="badge bg-primary-subtle text-primary border rounded-pill px-3 py-2 mb-3">Project #101 &bull; Professor: Dr. Zaigham Mushtaq</span>
        <h1 class="display-6 fw-bold text-dark mb-2">Centralized Library Catalog (OPAC)</h1>
        <p class="text-muted mx-auto mb-4" style="max-width: 600px;">Search our physical library for textbooks, software engineering references, algorithms, and course materials.</p>
        
        <form method="GET" action="/index.php" class="search-bar-large mb-4">
            <i class="fas fa-search"></i>
            <input type="text" name="q" class="form-control" placeholder="Search by Book Title, Author, or ISBN..." value="${query.q || ''}">
            <div class="d-flex justify-content-center gap-2 mt-3 flex-wrap">
                <select name="category" class="form-select form-select-sm" style="max-width: 250px;" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    ${data.categories.map(c => `<option value="${c.id}" ${cat == c.id ? 'selected' : ''}>${c.name}</option>`).join('')}
                </select>
                <button type="submit" class="btn btn-sm btn-primary-custom px-4"><i class="fas fa-filter me-1"></i> Filter</button>
                ${(q || cat) ? `<a href="/index.php" class="btn btn-sm btn-light-custom">Reset</a>` : ''}
            </div>
        </form>

        <div class="d-flex justify-content-center gap-4 text-muted small">
            <div><i class="fas fa-book me-1 text-primary"></i> <strong>${totalBooks}</strong> Titles</div>
            <div><i class="fas fa-layer-group me-1 text-success"></i> <strong>${availableCopies}</strong> Available Copies</div>
            <div><i class="fas fa-user-graduate me-1 text-info"></i> <strong>${totalStudents}</strong> Students</div>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-books text-primary me-2"></i>Available Books (${filteredBooks.length})</h5>
    </div>
    <div class="row g-3">
        ${filteredBooks.map(b => {
            const category = data.categories.find(c => c.id === b.category_id);
            return `<div class="col-md-6 col-lg-4">
                <div class="surface-card p-3 h-100 d-flex flex-column justify-content-between mb-0">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-light text-primary border">${category ? category.name : 'Computer Science'}</span>
                            ${b.available_copies > 2 ? '<span class="badge-status badge-available">Available</span>' : b.available_copies > 0 ? '<span class="badge-status badge-low-stock">Low Stock</span>' : '<span class="badge-status badge-out-of-stock">Out of Stock</span>'}
                        </div>
                        <h6 class="fw-bold text-dark mb-1">${b.title}</h6>
                        <div class="text-muted small mb-2"><i class="fas fa-pen-nib me-1"></i> ${b.author}</div>
                        <div class="small text-muted"><strong>ISBN:</strong> <code>${b.isbn}</code></div>
                    </div>
                    <div class="pt-3 mt-3 border-top d-flex justify-content-between align-items-center small">
                        <span class="badge bg-light text-dark border"><i class="fas fa-map-marker-alt text-danger me-1"></i> ${b.shelf_no} &bull; ${b.rack_no}</span>
                        <strong class="${b.available_copies > 0 ? 'text-success' : 'text-danger'}">${b.available_copies} / ${b.total_copies} Copies</strong>
                    </div>
                </div>
            </div>`;
        }).join('')}
    </div>

    <!-- Student Loan Checker -->
    <div class="surface-card mt-5" id="check-loans">
        <div class="surface-card-header bg-light">
            <h5><i class="fas fa-user-check text-primary"></i> Student Self-Service Borrowing Status</h5>
        </div>
        <div class="surface-card-body">
            <p class="text-muted small mb-3">Enter your Roll Number (e.g. <code>24-ST-072</code>) to check active loans and dues.</p>
            <form method="GET" action="/index.php#check-loans" class="row g-2 mb-3">
                <div class="col-sm-8 col-md-6">
                    <input type="text" name="check_roll_no" class="form-control" placeholder="Enter Roll Number (e.g. 24-ST-072)" value="${checkRoll}" required>
                </div>
                <div class="col-sm-4 col-md-2">
                    <button type="submit" class="btn btn-primary-custom w-100">Check Status</button>
                </div>
            </form>

            ${checkRoll ? (studentInfo ? `
                <div class="p-3 bg-light rounded-3 mb-3 border">
                    <h6 class="fw-bold text-dark mb-1">${studentInfo.full_name} (${studentInfo.roll_no})</h6>
                    <span class="small text-muted">${studentInfo.department} &bull; Active Loans: <strong>${studentLoans.length}</strong></span>
                </div>
                ${studentLoans.length ? `
                <table class="table table-custom">
                    <thead><tr><th>Issue Code</th><th>Book</th><th>Due Date</th><th>Status</th><th>Fine</th></tr></thead>
                    <tbody>
                        ${studentLoans.map(l => {
                            const bk = data.books.find(b => b.id === l.book_id);
                            return `<tr>
                                <td><code>${l.issue_code}</code></td>
                                <td><strong>${bk ? bk.title : 'Book'}</strong></td>
                                <td>${l.due_date}</td>
                                <td><span class="badge bg-light text-dark border">${l.status}</span></td>
                                <td class="text-danger fw-bold">Rs. ${(parseFloat(l.fine_amount) || 0).toFixed(2)}</td>
                            </tr>`;
                        }).join('')}
                    </tbody>
                </table>` : `<div class="alert alert-success small">No active borrowed books!</div>`}
            ` : `<div class="alert alert-warning small">No student found with roll number: <strong>${checkRoll}</strong></div>`) : ''}
        </div>
    </div>
</div>
</body>
</html>`;
    }

    // 2. DASHBOARD (/dashboard.php)
    if (route === '/dashboard.php') {
        const content = `
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1"><i class="fas fa-chart-pie text-primary me-2"></i>Library Overview & Statistics</h4>
                    <div class="text-muted small">Professor: <strong>Dr. Zaigham Mushtaq</strong> &bull; Lead Student: <strong>Muhammad Arshad (24-ST-072)</strong></div>
                </div>
                <div class="d-flex gap-2">
                    <a href="/issue_book.php" class="btn btn-primary-custom"><i class="fas fa-plus-circle me-1"></i> Issue Book</a>
                    <a href="/return_book.php" class="btn btn-light-custom"><i class="fas fa-undo me-1 text-success"></i> Return Book</a>
                    <a href="/reports.php" class="btn btn-light-custom"><i class="fas fa-file-export me-1 text-secondary"></i> Reports</a>
                </div>
            </div>

            ${overdueCount > 0 ? `
            <div class="alert alert-warning border-warning-subtle d-flex align-items-center justify-content-between shadow-sm rounded-3 mb-4">
                <div><strong>Action Required:</strong> There are <strong>${overdueCount} overdue loans</strong> with unpaid fines of <strong>Rs. ${unpaidFines.toFixed(2)}</strong>.</div>
                <a href="/fines.php" class="btn btn-sm btn-warning text-dark fw-bold">Review Fines</a>
            </div>` : ''}

            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl-3">
                    <div class="kpi-card card-blue">
                        <div class="d-flex justify-content-between align-items-center">
                            <div><div class="kpi-label">Unique Titles</div><div class="kpi-value">${totalBooks}</div><small class="text-muted">${totalCopies} physical copies</small></div>
                            <div class="kpi-icon icon-blue"><i class="fas fa-book"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="kpi-card card-green">
                        <div class="d-flex justify-content-between align-items-center">
                            <div><div class="kpi-label">Available on Shelf</div><div class="kpi-value text-success">${availableCopies}</div><small class="text-muted">Ready for loan</small></div>
                            <div class="kpi-icon icon-green"><i class="fas fa-check-circle"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="kpi-card card-amber">
                        <div class="d-flex justify-content-between align-items-center">
                            <div><div class="kpi-label">Active Issued</div><div class="kpi-value text-primary">${activeIssued}</div><small class="text-danger fw-semibold">${overdueCount} overdue</small></div>
                            <div class="kpi-icon icon-amber"><i class="fas fa-hand-holding"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="kpi-card card-purple">
                        <div class="d-flex justify-content-between align-items-center">
                            <div><div class="kpi-label">Registered Members</div><div class="kpi-value">${totalStudents}</div><small class="text-muted">Software Eng. Students</small></div>
                            <div class="kpi-icon icon-purple"><i class="fas fa-user-graduate"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-lg-8">
                    <div class="surface-card h-100">
                        <div class="surface-card-header"><h5><i class="fas fa-chart-bar text-primary"></i> Monthly Circulation Velocity</h5></div>
                        <div class="surface-card-body"><div style="height: 280px;"><canvas id="circulationChart"></canvas></div></div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="surface-card h-100">
                        <div class="surface-card-header"><h5><i class="fas fa-pie-chart text-primary"></i> Category Distribution</h5></div>
                        <div class="surface-card-body"><div style="height: 280px;"><canvas id="categoriesChart"></canvas></div></div>
                    </div>
                </div>
            </div>

            <div class="surface-card">
                <div class="surface-card-header"><h5><i class="fas fa-history text-primary"></i> Recent Circulation Activity</h5><a href="/issued_books.php" class="btn btn-sm btn-light-custom">View All</a></div>
                <div class="surface-card-body p-0">
                    <table class="table table-custom mb-0">
                        <thead><tr><th>Issue Code</th><th>Book</th><th>Student</th><th>Due Date</th><th>Status</th><th>Action</th></tr></thead>
                        <tbody>
                            ${data.book_issues.slice(0, 5).map(bi => {
                                const bk = data.books.find(b => b.id === bi.book_id);
                                const st = data.students.find(s => s.id === bi.student_id);
                                return `<tr>
                                    <td><code>${bi.issue_code}</code></td>
                                    <td><strong>${bk ? bk.title : 'Book'}</strong></td>
                                    <td>${st ? st.full_name : 'Student'} (${st ? st.roll_no : ''})</td>
                                    <td>${bi.due_date}</td>
                                    <td><span class="badge bg-light text-dark border">${bi.status}</span></td>
                                    <td>${bi.status !== 'Returned' ? `<a href="/return_book.php?code=${bi.issue_code}" class="btn btn-sm btn-outline-success">Return</a>` : '<span class="text-muted small">Done</span>'}</td>
                                </tr>`;
                            }).join('')}
                        </tbody>
                    </table>
                </div>
            </div>

            <script>
            document.addEventListener('DOMContentLoaded', function () {
                initDashboardCharts(
                    { labels: ${JSON.stringify(data.categories.map(c => c.name))}, counts: ${JSON.stringify(data.categories.map(c => data.books.filter(b => b.category_id === c.id).length))} },
                    { months: ['Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov'], issues: [14, 22, 35, 48, 42, ${activeIssued + 15}], returns: [10, 18, 30, 41, 39, 45] }
                );
            });
            </script>
        `;
        return wrapApp('Dashboard', content);
    }

    // 3. BOOKS INVENTORY (/books.php)
    if (route === '/books.php') {
        const q = (query.q || '').toLowerCase();
        const cat = query.category;
        const filtered = data.books.filter(b => {
            const matchQ = !q || b.title.toLowerCase().includes(q) || b.author.toLowerCase().includes(q) || b.isbn.toLowerCase().includes(q);
            const matchCat = !cat || b.category_id == cat;
            return matchQ && matchCat;
        });

        const content = `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1"><i class="fas fa-book text-primary me-2"></i>Books Inventory Repository</h4>
                    <div class="text-muted small">Manage book titles, catalog entries, copies on hand, and rack assignments</div>
                </div>
                <a href="/book_add.php" class="btn btn-primary-custom"><i class="fas fa-plus-circle me-1"></i> Add New Book</a>
            </div>

            <div class="surface-card mb-4">
                <div class="surface-card-body p-3">
                    <form method="GET" action="/books.php" class="row g-2 align-items-center">
                        <div class="col-md-7">
                            <input type="text" name="q" class="form-control" placeholder="Search by Title, Author, or ISBN..." value="${query.q || ''}">
                        </div>
                        <div class="col-md-3">
                            <select name="category" class="form-select" onchange="this.form.submit()">
                                <option value="">All Categories</option>
                                ${data.categories.map(c => `<option value="${c.id}" ${cat == c.id ? 'selected' : ''}>${c.name}</option>`).join('')}
                            </select>
                        </div>
                        <div class="col-md-2 d-flex gap-1">
                            <button type="submit" class="btn btn-primary-custom w-100">Filter</button>
                            ${(q || cat) ? `<a href="/books.php" class="btn btn-light-custom"><i class="fas fa-times"></i></a>` : ''}
                        </div>
                    </form>
                </div>
            </div>

            <div class="surface-card">
                <div class="surface-card-header">
                    <h5><span>Book Catalog</span> <span class="badge bg-secondary-subtle text-secondary ms-2">${filtered.length} items</span></h5>
                </div>
                <div class="surface-card-body p-0">
                    <table class="table table-custom mb-0">
                        <thead><tr><th>ISBN</th><th>Title & Author</th><th>Category</th><th>Shelf / Rack</th><th>Stock</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                        <tbody>
                            ${filtered.map(b => {
                                const category = data.categories.find(c => c.id === b.category_id);
                                return `<tr>
                                    <td><code>${b.isbn}</code></td>
                                    <td><div class="fw-bold text-dark">${b.title}</div><small class="text-muted">${b.author}</small></td>
                                    <td><span class="badge bg-light text-dark border">${category ? category.name : ''}</span></td>
                                    <td><small>${b.shelf_no} &bull; ${b.rack_no}</small></td>
                                    <td><strong>${b.available_copies}</strong> / ${b.total_copies}</td>
                                    <td>${b.available_copies > 2 ? '<span class="badge-status badge-available">Available</span>' : b.available_copies > 0 ? '<span class="badge-status badge-low-stock">Low Stock</span>' : '<span class="badge-status badge-out-of-stock">Out of Stock</span>'}</td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            ${b.available_copies > 0 ? `<a href="/issue_book.php?book_id=${b.id}" class="btn btn-outline-success">Issue</a>` : ''}
                                            <a href="/book_delete.php?id=${b.id}" class="btn btn-outline-danger" onclick="return confirm('Delete this book?')"><i class="fas fa-trash"></i></a>
                                        </div>
                                    </td>
                                </tr>`;
                            }).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
        `;
        return wrapApp('Books Inventory', content);
    }

    // 4. ADD BOOK (/book_add.php)
    if (route === '/book_add.php') {
        const content = `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1"><i class="fas fa-plus-circle text-primary me-2"></i>Add New Book to Inventory</h4>
                    <div class="text-muted small">Catalog incoming textbooks and reference volumes</div>
                </div>
                <a href="/books.php" class="btn btn-light-custom"><i class="fas fa-arrow-left me-1"></i> Back to Inventory</a>
            </div>

            <div class="surface-card">
                <div class="surface-card-body">
                    <form method="POST" action="/book_add.php">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">ISBN</label>
                                <input type="text" name="isbn" class="form-control" value="978-013-${Date.now().toString().slice(-6)}-1" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Book Title</label>
                                <input type="text" name="title" class="form-control" placeholder="e.g. Software Testing Principles" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Author</label>
                                <input type="text" name="author" class="form-control" placeholder="e.g. Paul Ammann" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Category</label>
                                <select name="category_id" class="form-select" required>
                                    ${data.categories.map(c => `<option value="${c.id}">${c.name}</option>`).join('')}
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Total Copies</label>
                                <input type="number" name="total_copies" class="form-control" value="5" min="1" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Shelf ID</label>
                                <input type="text" name="shelf_no" class="form-control" value="Shelf-SE-1">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Rack No</label>
                                <input type="text" name="rack_no" class="form-control" value="Rack-01">
                            </div>
                            <div class="col-12 mt-4 pt-3 border-top text-end">
                                <a href="/books.php" class="btn btn-light-custom me-2">Cancel</a>
                                <button type="submit" class="btn btn-primary-custom px-4"><i class="fas fa-save me-1"></i> Save to Inventory</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        `;
        return wrapApp('Add New Book', content);
    }

    // 5. STUDENTS DIRECTORY (/students.php)
    if (route === '/students.php') {
        const q = (query.q || '').toLowerCase();
        const filtered = data.students.filter(s => !q || s.full_name.toLowerCase().includes(q) || s.roll_no.toLowerCase().includes(q));

        const content = `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1"><i class="fas fa-user-graduate text-primary me-2"></i>Students & Members Directory</h4>
                    <div class="text-muted small">Manage enrolled university student memberships, borrowing limits, and loan eligibility</div>
                </div>
                <a href="/student_add.php" class="btn btn-primary-custom"><i class="fas fa-user-plus me-1"></i> Register New Student</a>
            </div>

            <div class="surface-card mb-4">
                <div class="surface-card-body p-3">
                    <form method="GET" action="/students.php" class="row g-2 align-items-center">
                        <div class="col-md-10">
                            <input type="text" name="q" class="form-control" placeholder="Search by Roll No (e.g. 24-ST-072), Name..." value="${query.q || ''}">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary-custom w-100">Search</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="surface-card">
                <div class="surface-card-header">
                    <h5><span>Enrolled Student Members</span> <span class="badge bg-secondary-subtle text-secondary ms-2">${filtered.length} total</span></h5>
                </div>
                <div class="surface-card-body p-0">
                    <table class="table table-custom mb-0">
                        <thead><tr><th>Roll Number</th><th>Student Name</th><th>Department & Semester</th><th>Phone</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                        <tbody>
                            ${filtered.map(s => `<tr>
                                <td><span class="badge bg-light text-dark border font-monospace">${s.roll_no}</span></td>
                                <td><strong>${s.full_name}</strong><div class="small text-muted">${s.email}</div></td>
                                <td>${s.department} &bull; <small class="text-muted">${s.semester}</small></td>
                                <td>${s.phone}</td>
                                <td><span class="badge-status badge-available">${s.status}</span></td>
                                <td class="text-end">
                                    <a href="/issue_book.php?student_id=${s.id}" class="btn btn-sm btn-outline-success me-1">Issue Book</a>
                                    <a href="/student_delete.php?id=${s.id}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this student?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>`).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
        `;
        return wrapApp('Students Directory', content);
    }

    // 6. ADD STUDENT (/student_add.php)
    if (route === '/student_add.php') {
        const content = `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1"><i class="fas fa-user-plus text-primary me-2"></i>Register New Student Member</h4>
                    <div class="text-muted small">Enroll university students into the centralized library system</div>
                </div>
                <a href="/students.php" class="btn btn-light-custom"><i class="fas fa-arrow-left me-1"></i> Back to Directory</a>
            </div>

            <div class="surface-card">
                <div class="surface-card-body">
                    <form method="POST" action="/student_add.php">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Roll Number</label>
                                <input type="text" name="roll_no" class="form-control font-monospace" placeholder="e.g. 24-ST-099" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Full Name</label>
                                <input type="text" name="full_name" class="form-control" placeholder="e.g. Ali Ahmed" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="e.g. ali@ptut.edu.pk" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Contact Phone</label>
                                <input type="text" name="phone" class="form-control" placeholder="e.g. +92 300 1234567" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Department</label>
                                <input type="text" name="department" class="form-control" value="Software Engineering Technology">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Semester</label>
                                <input type="text" name="semester" class="form-control" value="5th Semester">
                            </div>
                            <div class="col-12 mt-4 pt-3 border-top text-end">
                                <a href="/students.php" class="btn btn-light-custom me-2">Cancel</a>
                                <button type="submit" class="btn btn-primary-custom px-4"><i class="fas fa-user-check me-1"></i> Register Student</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        `;
        return wrapApp('Register Student', content);
    }

    // 7. ISSUE BOOK (/issue_book.php)
    if (route === '/issue_book.php') {
        const availableBooks = data.books.filter(b => b.available_copies > 0);
        const content = `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1"><i class="fas fa-arrow-circle-up text-primary me-2"></i>Issue Book to Student</h4>
                    <div class="text-muted small">Verify loan limits, assign circulation code, and schedule return</div>
                </div>
                <a href="/issued_books.php" class="btn btn-light-custom"><i class="fas fa-list me-1"></i> Circulation Records</a>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="surface-card">
                        <div class="surface-card-body">
                            <form method="POST" action="/issue_book.php">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label small fw-semibold">Select Enrolled Student <span class="text-danger">*</span></label>
                                        <select name="student_id" class="form-select" required>
                                            <option value="">-- Choose Student --</option>
                                            ${data.students.map(s => `<option value="${s.id}" ${query.student_id == s.id ? 'selected' : ''}>[${s.roll_no}] ${s.full_name} (${s.department})</option>`).join('')}
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-semibold">Select Available Book <span class="text-danger">*</span></label>
                                        <select name="book_id" class="form-select" required>
                                            <option value="">-- Choose Book on Shelf --</option>
                                            ${availableBooks.map(b => `<option value="${b.id}" ${query.book_id == b.id ? 'selected' : ''}>${b.title} (${b.available_copies} copies available)</option>`).join('')}
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Issue Date</label>
                                        <input type="date" name="issue_date" class="form-control" value="${new Date().toISOString().split('T')[0]}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Due Date (14 Days)</label>
                                        <input type="date" name="due_date" class="form-control" value="${new Date(Date.now() + 14 * 86400000).toISOString().split('T')[0]}" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-semibold">Remarks / Purpose</label>
                                        <input type="text" name="notes" class="form-control" placeholder="e.g. Lab Project 1 Reference">
                                    </div>
                                    <div class="col-12 mt-4 pt-3 border-top text-end">
                                        <a href="/issued_books.php" class="btn btn-light-custom me-2">Cancel</a>
                                        <button type="submit" class="btn btn-primary-custom px-4"><i class="fas fa-check-circle me-1"></i> Issue Book</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="surface-card">
                        <div class="surface-card-header"><h5><i class="fas fa-info-circle text-primary"></i> Lending Policy</h5></div>
                        <div class="surface-card-body small">
                            <p class="text-muted">Standard PTUT rules:</p>
                            <ul class="ps-3 text-muted">
                                <li>Standard loan duration is <strong>14 days</strong>.</li>
                                <li>Overdue books incur <strong>Rs. 10.00/day</strong> fine.</li>
                                <li>Maximum limit is <strong>3 books</strong> per student.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        `;
        return wrapApp('Issue Book', content);
    }

    // 8. RETURN BOOK (/return_book.php)
    if (route === '/return_book.php') {
        const activeLoans = data.book_issues.filter(i => i.status !== 'Returned');
        const selectedIssue = query.code ? activeLoans.find(i => i.issue_code === query.code) : activeLoans[0];
        const bk = selectedIssue ? data.books.find(b => b.id === selectedIssue.book_id) : null;
        const st = selectedIssue ? data.students.find(s => s.id === selectedIssue.student_id) : null;

        const content = `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1"><i class="fas fa-arrow-circle-down text-success me-2"></i>Process Book Return & Fine Settlement</h4>
                    <div class="text-muted small">Automatic fine calculation and shelf restocking</div>
                </div>
                <a href="/issued_books.php" class="btn btn-light-custom"><i class="fas fa-list me-1"></i> Circulation Records</a>
            </div>

            ${selectedIssue ? `
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="surface-card">
                        <div class="surface-card-header"><h5><i class="fas fa-undo text-success"></i> Return: <code>${selectedIssue.issue_code}</code></h5></div>
                        <div class="surface-card-body">
                            <form method="POST" action="/return_book.php">
                                <input type="hidden" name="issue_id" value="${selectedIssue.id}">
                                <div class="p-3 bg-light rounded-3 border mb-3">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <small class="text-muted d-block">Book Title</small>
                                            <strong>${bk ? bk.title : 'Book'}</strong>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-muted d-block">Student</small>
                                            <strong>${st ? st.full_name : 'Student'} (${st ? st.roll_no : ''})</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Return Date</label>
                                        <input type="date" name="return_date" class="form-control" value="${new Date().toISOString().split('T')[0]}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Calculated Fine (PKR)</label>
                                        <input type="number" step="0.50" name="fine_amount" class="form-control text-danger fw-bold" value="${selectedIssue.fine_amount || 0}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Fine Settlement Status</label>
                                        <select name="fine_status" class="form-select">
                                            <option value="Paid" selected>Paid (Cash Collected)</option>
                                            <option value="Unpaid">Unpaid (Leave as Balance)</option>
                                            <option value="Waived">Waived (Departmental Approval)</option>
                                            <option value="None">None (On Time)</option>
                                        </select>
                                    </div>
                                    <div class="col-12 mt-4 pt-3 border-top text-end">
                                        <a href="/issued_books.php" class="btn btn-light-custom me-2">Cancel</a>
                                        <button type="submit" class="btn btn-primary-custom px-4"><i class="fas fa-check-double me-1"></i> Complete Return & Restock</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>` : `<div class="alert alert-success">No active loans currently awaiting return.</div>`}
        `;
        return wrapApp('Return Book', content);
    }

    // 9. CIRCULATION RECORDS (/issued_books.php)
    if (route === '/issued_books.php') {
        const content = `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1"><i class="fas fa-clipboard-list text-primary me-2"></i>Circulation Transaction Ledger</h4>
                    <div class="text-muted small">Complete audit trail of all issued, returned, and overdue book loans</div>
                </div>
                <div class="d-flex gap-2">
                    <a href="/issue_book.php" class="btn btn-primary-custom"><i class="fas fa-plus-circle me-1"></i> Issue Book</a>
                    <a href="/return_book.php" class="btn btn-light-custom"><i class="fas fa-undo text-success me-1"></i> Return Book</a>
                </div>
            </div>

            <div class="surface-card">
                <div class="surface-card-body p-0">
                    <table class="table table-custom mb-0">
                        <thead><tr><th>Issue Code</th><th>Book</th><th>Student</th><th>Issue Date</th><th>Due Date</th><th>Return Date</th><th>Status</th><th>Fine</th><th class="text-end">Action</th></tr></thead>
                        <tbody>
                            ${data.book_issues.map(bi => {
                                const bk = data.books.find(b => b.id === bi.book_id);
                                const st = data.students.find(s => s.id === bi.student_id);
                                return `<tr>
                                    <td><code>${bi.issue_code}</code></td>
                                    <td><strong>${bk ? bk.title : 'Book'}</strong></td>
                                    <td>${st ? st.full_name : 'Student'} (${st ? st.roll_no : ''})</td>
                                    <td>${bi.issue_date}</td>
                                    <td>${bi.due_date}</td>
                                    <td>${bi.return_date || '—'}</td>
                                    <td><span class="badge bg-light text-dark border">${bi.status}</span></td>
                                    <td>${bi.fine_amount > 0 ? `<span class="text-danger fw-bold">Rs. ${bi.fine_amount} (${bi.fine_status})</span>` : 'Rs. 0.00'}</td>
                                    <td class="text-end">
                                        ${bi.status !== 'Returned' ? `<a href="/return_book.php?code=${bi.issue_code}" class="btn btn-sm btn-outline-success">Return</a>` : '<span class="text-muted small">Done</span>'}
                                    </td>
                                </tr>`;
                            }).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
        `;
        return wrapApp('Circulation Records', content);
    }

    // 10. OVERDUE & FINES (/fines.php)
    if (route === '/fines.php') {
        const finesList = data.book_issues.filter(i => i.status === 'Overdue' || i.fine_amount > 0);
        const content = `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1"><i class="fas fa-receipt text-danger me-2"></i>Overdue Tracking & Fine Settlement</h4>
                    <div class="text-muted small">Audit late returns and record fine collection</div>
                </div>
            </div>

            <div class="surface-card">
                <div class="surface-card-body p-0">
                    <table class="table table-custom mb-0">
                        <thead><tr><th>Issue Code</th><th>Book</th><th>Student</th><th>Due Date</th><th>Fine Amount</th><th>Status</th><th class="text-end">Action</th></tr></thead>
                        <tbody>
                            ${finesList.map(f => {
                                const bk = data.books.find(b => b.id === f.book_id);
                                const st = data.students.find(s => s.id === f.student_id);
                                return `<tr>
                                    <td><code>${f.issue_code}</code></td>
                                    <td><strong>${bk ? bk.title : 'Book'}</strong></td>
                                    <td>${st ? st.full_name : 'Student'}</td>
                                    <td>${f.due_date}</td>
                                    <td class="text-danger fw-bold fs-6">Rs. ${f.fine_amount.toFixed(2)}</td>
                                    <td><span class="badge bg-light text-dark border">${f.fine_status}</span></td>
                                    <td class="text-end">
                                        ${f.fine_status === 'Unpaid' ? `
                                        <form method="POST" action="/fines.php" class="d-inline">
                                            <input type="hidden" name="issue_id" value="${f.id}">
                                            <input type="hidden" name="action_status" value="Paid">
                                            <button type="submit" class="btn btn-sm btn-outline-success">Receive Payment</button>
                                        </form>` : '<span class="text-success small">Settled</span>'}
                                    </td>
                                </tr>`;
                            }).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
        `;
        return wrapApp('Fines Management', content);
    }

    // 11. REPORTS (/reports.php)
    if (route === '/reports.php') {
        const content = `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1"><i class="fas fa-file-alt text-primary me-2"></i>Analytics & Audit Reports</h4>
                    <div class="text-muted small">Export spreadsheets or generate printable summaries</div>
                </div>
                <div class="d-flex gap-2">
                    <button onclick="window.print()" class="btn btn-light-custom"><i class="fas fa-print me-1"></i> Print</button>
                </div>
            </div>

            <div class="surface-card mb-4">
                <div class="surface-card-header"><h5>Circulation Activity Summary</h5></div>
                <div class="surface-card-body p-0">
                    <table class="table table-custom mb-0">
                        <thead><tr><th>Issue Code</th><th>Book</th><th>Student</th><th>Issue Date</th><th>Due Date</th><th>Return Date</th><th>Status</th><th>Fine</th></tr></thead>
                        <tbody>
                            ${data.book_issues.map(bi => {
                                const bk = data.books.find(b => b.id === bi.book_id);
                                const st = data.students.find(s => s.id === bi.student_id);
                                return `<tr>
                                    <td><code>${bi.issue_code}</code></td>
                                    <td><strong>${bk ? bk.title : 'Book'}</strong></td>
                                    <td>${st ? st.full_name : 'Student'}</td>
                                    <td>${bi.issue_date}</td>
                                    <td>${bi.due_date}</td>
                                    <td>${bi.return_date || '—'}</td>
                                    <td>${bi.status}</td>
                                    <td>Rs. ${bi.fine_amount.toFixed(2)}</td>
                                </tr>`;
                            }).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
        `;
        return wrapApp('Reports', content);
    }

    // 12. SETTINGS (/settings.php)
    if (route === '/settings.php') {
        const content = `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1"><i class="fas fa-cog text-primary me-2"></i>System & Institutional Settings</h4>
                    <div class="text-muted small">Configure university headers and circulation rules</div>
                </div>
            </div>

            <div class="surface-card">
                <div class="surface-card-body">
                    <form method="POST" action="/settings.php">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">University Name</label>
                                <input type="text" name="university_name" class="form-control" value="${data.settings.university_name}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Supervising Professor</label>
                                <input type="text" name="instructor_name" class="form-control" value="${data.settings.instructor_name}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Fine Rate Per Day (PKR)</label>
                                <input type="number" step="0.50" name="fine_per_day" class="form-control" value="${data.settings.fine_per_day}">
                            </div>
                            <div class="col-12 mt-4 pt-3 border-top text-end">
                                <button type="submit" class="btn btn-primary-custom px-4"><i class="fas fa-save me-1"></i> Save Changes</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        `;
        return wrapApp('Settings', content);
    }

    // 13. SYSTEM DOCS & ER DIAGRAM (/system_docs.php)
    if (route === '/system_docs.php') {
        const content = `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1"><i class="fas fa-project-diagram text-primary me-2"></i>Academic Architecture & ER Diagram</h4>
                    <div class="text-muted small">PTUT Project #101 &bull; Professor: <strong>Dr. Zaigham Mushtaq</strong></div>
                </div>
                <a href="/database/library_db.sql" download class="btn btn-primary-custom"><i class="fas fa-database me-1"></i> Download library_db.sql</a>
            </div>

            <div class="surface-card mb-4">
                <div class="surface-card-header"><h5>04 | 4-Month Implementation Milestone Roadmap</h5></div>
                <div class="surface-card-body p-0">
                    <table class="table table-custom mb-0">
                        <thead><tr><th>Timeline</th><th>Key Deliverables</th><th>Status</th></tr></thead>
                        <tbody>
                            <tr><td class="fw-bold text-primary">Month 1</td><td>Requirements analysis, database design, ER diagram, system flowchart, and UI design</td><td><span class="badge bg-success-subtle text-success">Completed</span></td></tr>
                            <tr><td class="fw-bold text-primary">Month 2</td><td>Book management, student/member management, login system, and MySQL database integration</td><td><span class="badge bg-success-subtle text-success">Completed</span></td></tr>
                            <tr><td class="fw-bold text-primary">Month 3</td><td>Book issue/return module, book availability tracking, fine calculation, and search functionality</td><td><span class="badge bg-success-subtle text-success">Completed</span></td></tr>
                            <tr><td class="fw-bold text-primary">Month 4</td><td>Testing, bug fixing, reports/dashboard, documentation, and final deployment</td><td><span class="badge bg-success-subtle text-success">Completed</span></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="surface-card">
                <div class="surface-card-header"><h5>Relational Database Schema (MySQL / InnoDB)</h5></div>
                <div class="surface-card-body">
                    <div class="row g-3">
                        <div class="col-md-4"><div class="arch-card"><strong>categories</strong><br><small>id (PK), name, code, description</small></div></div>
                        <div class="col-md-4"><div class="arch-card border-primary"><strong>books</strong><br><small>id (PK), isbn, title, author, category_id (FK), total_copies, available_copies, shelf_no, rack_no</small></div></div>
                        <div class="col-md-4"><div class="arch-card border-primary"><strong>students</strong><br><small>id (PK), roll_no, full_name, email, phone, department, semester, status</small></div></div>
                        <div class="col-12"><div class="arch-card border-success"><strong>book_issues (Circulation Bridge)</strong><br><small>id (PK), issue_code, book_id (FK), student_id (FK), issue_date, due_date, return_date, status, fine_amount, fine_status</small></div></div>
                    </div>
                </div>
            </div>
        `;
        return wrapApp('Architecture & Roadmap', content);
    }

    // 14. LOGIN (/login.php)
    if (route === '/login.php') {
        return `<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Login - PTUT Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        body { background: #f8fafc; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .login-box { max-width: 420px; width: 100%; background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 2rem; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
    <div class="login-box text-center">
        <img src="/assets/images/ptut-logo.svg" alt="PTUT Logo" width="60" class="mb-3">
        <h5 class="fw-bold mb-1">Punjab Tianjin University of Technology</h5>
        <div class="text-muted small mb-3">Project #101: Library Management System</div>
        <a href="/dashboard.php" class="btn btn-primary-custom w-100 py-2 mb-2">Sign in as Dr. Zaigham Mushtaq (Admin)</a>
        <a href="/dashboard.php" class="btn btn-light-custom w-100 py-2 mb-3">Sign in as Muhammad Arshad (Librarian)</a>
        <a href="/index.php" class="small text-muted text-decoration-none">Back to Public Student OPAC</a>
    </div>
</body>
</html>`;
    }

    // Default Fallback: redirect to dashboard
    return wrapApp('Dashboard', `<script>window.location.href='/dashboard.php';</script>`);
}

server.listen(PORT, () => {
    console.log(`=====================================================================`);
    console.log(`  Punjab Tianjin University of Technology (PTUT)`);
    console.log(`  Department of Software Engineering Technology - Project #101`);
    console.log(`  Library Management System - Live Server Started!`);
    console.log(`=====================================================================`);
    console.log(`  URL: http://localhost:${PORT}`);
    console.log(`  Professor: Dr. Zaigham Mushtaq | Student: Muhammad Arshad (24-ST-072)`);
    console.log(`=====================================================================`);
});
