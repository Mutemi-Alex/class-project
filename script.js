console.log("Library JavaScript loaded");
const bookForm = document.getElementById("book-form");
const bookList = document.getElementById("book-list");
const searchInput = document.getElementById("search");
const formMessage = document.getElementById("form-message");
const totalBooks = document.getElementById("total-books");

// Create a safe table row from a book returned by PHP

function displayBook(book) {
    const row = document.createElement("tr");
    row.dataset.book = "true";
    row.dataset.id = book.id;

    const status = Number(book.available_copies) > 0
        ? "Available"
        : "Borrowed";

    const values = [
        book.book_code,
        book.title,
        book.author,
        book.category,
        book.isbn || "—",
        String(book.quantity),
        status
    ];

    values.forEach(function (value) {
        const cell = document.createElement("td");
        cell.textContent = value;
        row.appendChild(cell);
    });

    const actions = document.createElement("td");
//Adding edit button
    const editButton = document.createElement("button");
    editButton.type = "button";
    editButton.textContent = "Edit";
    editButton.addEventListener("click", function () {
        editBook(book);
    });
//Adding delete button
    const deleteButton = document.createElement("button");
    deleteButton.type = "button";
    deleteButton.textContent = "Delete";
    deleteButton.addEventListener("click", function () {
        deleteBook(book);
    });

    actions.append(editButton, " ", deleteButton);
    row.appendChild(actions);
    bookList.appendChild(row);
}

async function editBook(book) {
    const title = prompt("Book title:", book.title);
    if (title === null) return;

    const author = prompt("Author:", book.author);
    if (author === null) return;

    const category = prompt(
        "Category (ICT, Business, Science, Literature, Other):",
        book.category
    );
    if (category === null) return;

    const isbn = prompt("ISBN:", book.isbn || "");
    if (isbn === null) return;

    const quantityText = prompt("Total copies:", book.quantity);
    if (quantityText === null) return;

    const quantity = Number(quantityText);

    if (!Number.isInteger(quantity) || quantity < 1 || quantity > 1000) {
        alert("Quantity must be a whole number between 1 and 1000.");
        return;
    }

    const data = new FormData();
    data.append("id", book.id);
    data.append("title", title.trim());
    data.append("author", author.trim());
    data.append("category", category.trim());
    data.append("isbn", isbn.trim());
    data.append("quantity", String(quantity));

    try {
        const response = await fetch("update-book.php", {
            method: "POST",
            body: data
        });
        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Update failed.");
        }

        formMessage.textContent = result.message;
        await loadBooks();
    } catch (error) {
        formMessage.textContent = error.message;
    }
}

async function deleteBook(book) {
    if (!confirm(`Delete "${book.title}" from the catalogue?`)) {
        return;
    }

    const data = new FormData();
    data.append("id", book.id);

    try {
        const response = await fetch("delete-book.php", {
            method: "POST",
            body: data
        });
        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Delete failed.");
        }

        formMessage.textContent = result.message;
        await loadBooks();
    } catch (error) {
        formMessage.textContent = error.message;
    }
}


// Update the dashboard count
function updateBookCount() {
    totalBooks.textContent =
        bookList.querySelectorAll("tr[data-book]").length;
}

// Load books from the database through PHP

async function loadBooks() {
    bookList.replaceChildren();

    try {
        const response = await fetch("list-books.php");
        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Unable to load books.");
        }

        if (!Array.isArray(result.books)) {
            throw new Error("The server did not return a valid book list.");
        }

        if (result.books.length === 0) {
            const row = document.createElement("tr");
            const cell = document.createElement("td");

            cell.colSpan = 8;
            cell.textContent = "No books registered yet.";

            row.appendChild(cell);
            bookList.appendChild(row);
        } else {
            result.books.forEach(function (book) {
                displayBook(book);
            });
        }

        updateBookCount();
        filterBooks();

    } catch (error) {
        console.error("Error loading books:", error);

        bookList.replaceChildren();

        const row = document.createElement("tr");
        const cell = document.createElement("td");

        cell.colSpan = 8;
        cell.textContent = "Could not load books. Check the Console.";

        row.appendChild(cell);
        bookList.appendChild(row);

        formMessage.textContent = error.message;
    }
}

// Search by any displayed book detail
function filterBooks() {
    const searchTerm = searchInput.value.toLowerCase().trim();

    bookList.querySelectorAll("tr[data-book]").forEach(function (row) {
        row.hidden =
            !row.textContent.toLowerCase().includes(searchTerm);
    });
}

// Register a book and save it in MySQL
bookForm.addEventListener("submit", async function (event) {
    event.preventDefault();

    const submitButton = bookForm.querySelector(
        'button[type="submit"]'
    );

    submitButton.disabled = true;
    formMessage.textContent = "Saving book...";

    try {
        const response = await fetch("add-book.php", {
            method: "POST",
            body: new FormData(bookForm)
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || "Unable to save the book."
            );
        }

        formMessage.textContent = result.message;

        bookForm.reset();
        document.getElementById("quantity").value = 1;

        // Retrieve the saved database records again
        await loadBooks();
    } catch (error) {
        formMessage.textContent =
            error.message || "Could not contact the server.";
    } finally {
        submitButton.disabled = false;
    }
});

searchInput.addEventListener("input", filterBooks);

// Mark each actual book row so counts and search ignore messages
const originalDisplayBook = displayBook;

displayBook = function (book) {
    originalDisplayBook(book);
    bookList.lastElementChild.dataset.book = "true";
};

// Load the database catalogue when the page opens
loadBooks();

// Member registration elements
const memberForm = document.getElementById("member-form");
const memberList = document.getElementById("member-list");
const memberMessage = document.getElementById("member-message");
const totalMembers = document.getElementById("total-members");

// Display one member in the table
function displayMember(member) {
    const row = document.createElement("tr");

    const values = [
        member.member_code,
        member.full_name,
        member.email || "—",
        member.phone || "—",
        member.member_type
    ];

    values.forEach(function (value) {
        const cell = document.createElement("td");
        cell.textContent = value;
        row.appendChild(cell);
    });

    memberList.appendChild(row);
}

// Retrieve members from MySQL

async function loadMembers() {
    try {
        const response = await fetch("list-members.php");
        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || "Unable to load members."
            );
        }

        if (!Array.isArray(result.members)) {
            throw new Error("Invalid members data.");
        }

        // Clear previous member rows
        memberList.replaceChildren();

        // Display all members from MySQL
        result.members.forEach(function (member) {
            displayMember(member);
        });

        // Update dashboard counter
        if (totalMembers) {
            totalMembers.textContent = result.members.length;
        } else {
            console.error("Element #total-members not found!");
        }

        // Display message if database contains no members
        if (result.members.length === 0) {
            const row = document.createElement("tr");
            const cell = document.createElement("td");

            cell.colSpan = 5;
            cell.textContent = "No members registered yet.";

            row.appendChild(cell);
            memberList.appendChild(row);
        }

        console.log("Members loaded:", result.members.length);

    } catch (error) {
        console.error("Member loading error:", error);

        if (memberMessage) {
            memberMessage.textContent = error.message;
        }
    }
}

// Register a new member
memberForm.addEventListener("submit", async function (event) {
    event.preventDefault();

    const submitButton = memberForm.querySelector(
        'button[type="submit"]'
    );

    submitButton.disabled = true;
    memberMessage.textContent = "Registering member...";

    try {
        const response = await fetch("register-member.php", {
            method: "POST",
            body: new FormData(memberForm)
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || "Registration failed."
            );
        }

        memberMessage.textContent = result.message;
        memberForm.reset();

        await loadMembers();

    } catch (error) {
        memberMessage.textContent = error.message;
    } finally {
        submitButton.disabled = false;
    }
});

// Load members when the webpage opens
loadMembers();

// Stage 10: Book issuing

const loanForm = document.getElementById("loan-form");
const loanMember = document.getElementById("loan-member");
const loanBook = document.getElementById("loan-book");
const loanMessage = document.getElementById("loan-message");
const dueDateInput = document.getElementById("due-date");

// Add an option to a dropdown safely
function addLoanOption(select, value, label) {
    const option = document.createElement("option");
    option.value = value;
    option.textContent = label;
    select.appendChild(option);
}

// Retrieve members and available books

async function loadLoanOptions() {
    console.log("Loading loan options...");

    loanMember.replaceChildren();
    loanBook.replaceChildren();

    addLoanOption(loanMember, "", "Select a member");
    addLoanOption(loanBook, "", "Select an available book");

    try {
        const response = await fetch("loan-options.php");

        console.log("HTTP status:", response.status);

        const result = await response.json();

        console.log("PHP response:", result);

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || "Failed to load loan options."
            );
        }

        if (!Array.isArray(result.members) ||
            !Array.isArray(result.books)) {
            throw new Error("Invalid data received from PHP.");
        }

        result.members.forEach(function (member) {
            addLoanOption(
                loanMember,
                member.id,
                member.member_code + " - " + member.full_name
            );
        });

        result.books.forEach(function (book) {
            addLoanOption(
                loanBook,
                book.id,
                book.title + " (" +
                book.available_copies + " available)"
            );
        });

        console.log("Members:", result.members.length);
        console.log("Books:", result.books.length);

        console.log(
            "Member options:", loanMember.options.length
        );

        console.log(
            "Book options:", loanBook.options.length
        );

    } catch (error) {
        console.error("Loan options error:", error);
        loanMessage.textContent = error.message;
    }
}


// Issue a book
loanForm.addEventListener("submit", async function (event) {
    event.preventDefault();

    const button = loanForm.querySelector(
        'button[type="submit"]'
    );

    button.disabled = true;
    loanMessage.textContent = "Issuing book...";

    try {
        const response = await fetch("issue-book.php", {
            method: "POST",
            body: new FormData(loanForm)
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || "Unable to issue book."
            );
        }

        loanMessage.textContent = result.message;
        loanForm.reset();

        // Refresh catalogue and borrowing choices
        await Promise.all([
            loadBooks(),
            loadLoanOptions()
        ]);

    } catch (error) {
        console.error("Book issuing error:", error);
        loanMessage.textContent = error.message;
    } finally {
        button.disabled = false;
    }
});

// Load borrowing options when the page opens
loadLoanOptions();

const loanList = document.getElementById("loan-list");
const activeLoans = document.getElementById("active-loans");

async function loadLoans() {
    try {
        const response = await fetch("list-loans.php");
        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Unable to load loans.");
        }

        loanList.replaceChildren();

        if (activeLoans) {
            activeLoans.textContent = result.loans.length;
        }

        if (result.loans.length === 0) {
            const row = document.createElement("tr");
            const cell = document.createElement("td");

            cell.colSpan = 7;
            cell.textContent = "No active loans.";

            row.appendChild(cell);
            loanList.appendChild(row);
            return;
        }

        result.loans.forEach(function (loan) {
            const row = document.createElement("tr");

            const values = [
                loan.id,
                `${loan.book_code} - ${loan.title}`,
                `${loan.member_code} - ${loan.full_name}`,
                loan.issue_date,
                loan.due_date,
                loan.status
            ];

            values.forEach(function (value) {
                const cell = document.createElement("td");
                cell.textContent = value;
                row.appendChild(cell);
            });

            const actionCell = document.createElement("td");
            const button = document.createElement("button");

            button.type = "button";
            button.textContent = "Return";

            button.addEventListener("click", function () {
                returnBook(loan.id);
            });

            actionCell.appendChild(button);
            row.appendChild(actionCell);
            loanList.appendChild(row);
        });

    } catch (error) {
        console.error("Loan loading error:", error);
        loanMessage.textContent = error.message;
    }
}

async function returnBook(loanId) {
    if (!confirm("Confirm this book has been returned?")) {
        return;
    }

    const data = new FormData();
    data.append("loan_id", loanId);

    try {
        const response = await fetch("return-book.php", {
            method: "POST",
            body: data
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Return failed.");
        }

        loanMessage.textContent = result.message;

        await Promise.all([
            loadLoans(),
            loadBooks(),
            loadLoanOptions()
        ]);

    } catch (error) {
        console.error("Return error:", error);
        loanMessage.textContent = error.message;
    }
}

loadLoans();

const overdueList = document.getElementById("overdue-list");

async function loadOverdueBooks() {
    if (!overdueList) return;

    try {
        const response = await fetch("overdue-books.php");
        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || "Unable to load overdue books."
            );
        }

        overdueList.replaceChildren();

        if (result.overdue_books.length === 0) {
            const row = document.createElement("tr");
            const cell = document.createElement("td");

            cell.colSpan = 6;
            cell.textContent = "No overdue books found.";

            row.appendChild(cell);
            overdueList.appendChild(row);
            return;
        }

        result.overdue_books.forEach(function (loan) {
            const row = document.createElement("tr");

            const values = [
                loan.book_code,
                loan.title,
                loan.full_name,
                loan.issue_date,
                loan.due_date,
                loan.days_overdue
            ];

            values.forEach(function (value) {
                const cell = document.createElement("td");
                cell.textContent = value;
                row.appendChild(cell);
            });

            overdueList.appendChild(row);
        });

    } catch (error) {
        console.error("Overdue report error:", error);
        overdueList.textContent =
            "Unable to display overdue books.";
    }
}

loadOverdueBooks();

const historyList = document.getElementById("history-list");
const historySearch = document.getElementById("history-search");

async function loadLoanHistory() {
    if (!historyList) return;

    try {
        const response = await fetch("loan-history.php");
        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || "Unable to load loan history."
            );
        }

        historyList.replaceChildren();

        if (result.history.length === 0) {
            const row = document.createElement("tr");
            const cell = document.createElement("td");

            cell.colSpan = 7;
            cell.textContent = "No borrowing history found.";

            row.appendChild(cell);
            historyList.appendChild(row);
            return;
        }

        result.history.forEach(function (loan) {
            const row = document.createElement("tr");

            const values = [
                loan.id,
                loan.title,
                loan.full_name,
                loan.issue_date,
                loan.due_date,
                loan.return_date || "Not returned",
                loan.status
            ];

            values.forEach(function (value) {
                const cell = document.createElement("td");
                cell.textContent = value;
                row.appendChild(cell);
            });

            historyList.appendChild(row);
        });

        filterLoanHistory();

    } catch (error) {
        console.error("History error:", error);
        historyList.textContent =
            "Unable to display loan history.";
    }
}

function filterLoanHistory() {
    if (!historyList || !historySearch) return;

    const searchText = historySearch.value.toLowerCase();

    historyList.querySelectorAll("tr").forEach(function (row) {
        const text = row.textContent.toLowerCase();

        row.hidden = !text.includes(searchText);
    });
}

if (historySearch) {
    historySearch.addEventListener("input", filterLoanHistory);
}

loadLoanHistory();

async function loadDashboardStats() {
    try {
        const response = await fetch("dashboard-stats.php");
        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || "Unable to load statistics."
            );
        }

        const counters = {
            "total-books": result.total_books,
            "total-members": result.total_members,
            "active-loans": result.active_loans,
            "total-overdue": result.overdue_books
        };

        Object.entries(counters).forEach(function ([id, value]) {
            const element = document.getElementById(id);

            if (element) {
                element.textContent = value;
            }
        });

    } catch (error) {
        console.error("Dashboard error:", error);
    }
}

loadDashboardStats();

function setMinimumDueDate() {
    if (!dueDateInput) return;

    const today = new Date();

    const year = today.getFullYear();
    const month = String(
        today.getMonth() + 1
    ).padStart(2, "0");

    const day = String(
        today.getDate()
    ).padStart(2, "0");

    dueDateInput.min = `${year}-${month}-${day}`;

    if (dueDateInput.value &&
        dueDateInput.value < dueDateInput.min) {
        dueDateInput.value = "";
    }
}

setMinimumDueDate();





