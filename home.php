<?php
require_once __DIR__ . "/includes/auth.php";
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
    <a href="#main-content" class="skip-link">
    Skip to main content
</a>
   <header class="header">
    <img src="images/logo.jpg" alt="Library Logo" class="logo" height="70px" width="70px">

    <h2>Library Management System</h2>
</header>

    <nav class="navigation" aria-label="Main navigation">
        <a href="#dashboard">Dashboard</a>
        <a href="#books">Books</a>
        <a href="#add-book">Add Book</a>
        <a href="#members">Members</a> 
        <a href="add-user.php" id="user-management-link">
    Manage Users
        </a>
        <a href="#loans">Loans</a>
        <a href="logout.php">Logout</a>
    </nav>

    <main id="main-content" tabindex="-1" class="container">
        <section id="dashboard">
            <h2>Dashboard</h2>
            <div class="cards">
                <article class="card">
                    <h3>Total Books</h3>
                    <p id="total-books">3</p>
                </article>
                <article class="card">
                     <h3>Total Members</h3>
                         <p id="total-members">0</p>
                        </article>
                <article class="card">
    <h3>Active Loans</h3>
    <p id="active-loans">0</p>
</article>
<article class="card">
    <h3>Overdue Books</h3>
    <p id="total-overdue">0</p>
</article>
            </div>
        </section>

        <section id="add-book">
            <h2>Register a New Book</h2>

            <form id="book-form" class="book-form">
                <div class="form-group">
                    <label for="title">Book title</label>
                    <input type="text" id="title" name="title"
                           placeholder="e.g. Web Development Basics"
                           required maxlength="100">
                </div>

                <div class="form-group">
                    <label for="author">Author</label>
                    <input type="text" id="author" name="author"
                           placeholder="Enter author's name"
                           required maxlength="100">
                </div>

                <div class="form-group">
                    <label for="isbn">ISBN (optional)</label>
                    <input type="text" id="isbn" name="isbn"
                           placeholder="Enter ISBN">
                </div>

                <div class="form-group">
                    <label for="category">Category</label>
                    <select id="category" name="category" required>
                        <option value="">Select category</option>
                        <option value="ICT">ICT</option>
                        <option value="Business">Business</option>
                        <option value="Science">Science</option>
                        <option value="Literature">Literature</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="quantity">Number of copies</label>
                    <input type="number" id="quantity" name="quantity"
                           min="1" max="1000" value="1" required>
                </div>

                <button type="submit">Add Book</button>
                <p id="form-message" role="status" aria-live="polite"></p>
            </form>
        </section>

        <section id="books">
            <h2>Book Catalogue</h2>

            <label for="search">Search by title, author or category</label>
            <input type="search" id="search"
                   placeholder="Type to search books...">

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Book ID</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>ISBN</th>
                            <th>Copies</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    
<tbody id="book-list">
    <tr>
        <td colspan="8">Loading books...</td>
    </tr>
</tbody>

                </table>
            </div>
        </section>

        
<section id="members">
    <h2>Member Registration</h2>

    <form id="member-form" class="book-form">
        <div class="form-group">
            <label for="full-name">Full Name</label>
            <input type="text" id="full-name"
                   name="full_name" required maxlength="100">
        </div>

        <div class="form-group">
            <label for="member-email">Email</label>
            <input type="email" id="member-email"
                   name="email">
        </div>

        <div class="form-group">
            <label for="member-phone">Phone Number</label>
            <input type="tel" id="member-phone"
                   name="phone" maxlength="20">
        </div>

        <div class="form-group">
            <label for="member-type">Member Type</label>
            <select id="member-type" name="member_type" required>
                <option value="">Select Member Type</option>
                <option value="Student">Student</option>
                <option value="Trainer">Trainer</option>
                <option value="Staff">Staff</option>
            </select>
        </div>

        <button type="submit">Register Member</button>
        <p id="member-message" role="status" aria-live="polite"></p>
    </form>

    <h3>Registered Members</h3>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Member Code</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Member Type</th>
                </tr>
            </thead>
            <tbody id="member-list">
                <tr>
                    <td colspan="5">Loading members...</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>


       
<section id="loans">
    <h2>Book Issuing</h2>

    <form id="loan-form" class="book-form">

        <div class="form-group">
            <label for="loan-member">Select Member</label>
            <select id="loan-member" name="member_id" required>
                <option value="">Loading members...</option>
            </select>
        </div>

        <div class="form-group">
            <label for="loan-book">Select Book</label>
            <select id="loan-book" name="book_id" required>
                <option value="">Loading available books...</option>
            </select>
        </div>

        <div class="form-group">
            <label for="due-date">Due Date</label>
            <input type="date" id="due-date"
                   name="due_date" required>
        </div>

        <button type="submit">Issue Book</button>

        <p id="loan-message" role="status"
           aria-live="polite"></p>
    </form>
    
<h3>Active Book Loans</h3>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Loan ID</th>
                <th>Book</th>
                <th>Borrower</th>
                <th>Issue Date</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="loan-list">
            <tr>
                <td colspan="7">Loading active loans...</td>
            </tr>
        </tbody>
    </table>
    
<section id="overdue-section">
    <h2>Overdue Books Report</h2>

    <p>
        Books that have passed their due dates
        and have not yet been returned.
    </p>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Book Code</th>
                    <th>Book Title</th>
                    <th>Borrower</th>
                    <th>Issue Date</th>
                    <th>Due Date</th>
                    <th>Days Overdue</th>
                </tr>
            </thead>

            <tbody id="overdue-list">
                <tr>
                    <td colspan="6">
                        Loading overdue books...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    
</section>

<section id="loan-history-section">
    <h2>Loan History</h2>

    <p>View all book borrowing and return transactions.</p>

    <input
        type="search"
        id="history-search"
        placeholder="Search by book, member or status"
        aria-label="Search loan history"
    >
    <a href="print-loan-history.php" target="_blank"
   rel="noopener">
    Print Loan History
</a>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Loan ID</th>
                    <th>Book Title</th>
                    <th>Borrower</th>
                    <th>Issue Date</th>
                    <th>Due Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody id="history-list">
                <tr>
                    <td colspan="7">Loading loan history...</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>


</div>

</section>

    </main>

    <footer>
        <p>&copy; 2026 My Library Management System</p>
    </footer>
</body>
</html>
