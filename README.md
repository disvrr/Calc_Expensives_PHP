# Expense Calculator

## About the Project

**Expense Calculator** is a simple personal finance management application designed to help users track their daily expenses and better understand their spending habits.

The application provides a personal space where users can register, manage their expenses, view their spending history, and monitor the total amount of money they spend.

The main goal of the project is to make everyday expense tracking simple, accessible, and convenient.

## Main Features

- **Personal Accounts** – Users can create their own accounts and access their personal expense records.
- **User Authentication** – Secure login and registration with password hashing.
- **Expense Tracking** – Add expenses by specifying a name and amount.
- **Expense History** – Keep track of previously recorded transactions.
- **Automatic Calculations** – Calculate the total amount of all recorded expenses.
- **Individual Data Storage** – Each user's expenses are stored separately.
- **Session Management** – Stay logged in while navigating between application pages.

## Tech Stack

| Technology | Purpose |
|---|---|
| PHP | Backend logic and application functionality |
| HTML5 | Page structure and forms |
| JSON | File-based data storage |
| XAMPP | Local development environment |

## Setup
### 4. Start the Server

1. Open the XAMPP Control Panel.
2. Start **Apache**.
3. Make sure the `data` directory is writable by PHP.

### 5. Open the Application

Navigate to:

```text
http://localhost/Calc_Expensives_PHP/
```

## How to Use

1. Open the application in your browser.
2. Register a new account.
3. Log in using your username and password.
4. Add expenses by entering a description and amount.
5. View your expense history and total spending.
6. Log out when you finish.

## Data Storage

The application uses JSON files.

- `users.json` stores registered users and hashed passwords.
- `user_1.json`, `user_2.json`, etc. store individual users' expenses.

## Future Improvements

The project can be extended with additional features to become a more complete personal finance management system.

Some possible improvements include:

- **Expense Categories** – Organize expenses into categories such as Food, Transport, Shopping, Entertainment, Bills, and Healthcare.
- **Monthly Statistics** – View spending summaries by day, week, or month.
- **Budget Planning** – Set monthly spending limits and monitor budget usage.
- **Data Visualization** – Add charts and graphs to make spending patterns easier to understand.
- **Income Tracking** – Record income alongside expenses to calculate the overall financial balance.
- **Transaction Editing and Deletion** – Update or remove previously recorded expenses.
- **Search and Filtering** – Find transactions by name, category, date, or amount.
- **Export Reports** – Download financial records in CSV or PDF format.
- **Responsive Interface** – Improve the design for comfortable use on mobile devices.
- **Database Integration** – Replace JSON file storage with MySQL for more scalable data management.

