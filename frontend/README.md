# Budget Buddy — Microservices Structure

```
budget-buddy/
├── frontend/                        # UI layer (views only)
│   ├── assets/
│   │   ├── css/
│   │   │   ├── styles.css
│   │   │   └── login_styles.css
│   │   ├── js/
│   │   │   └── script.js
│   │   └── img/                     # logo, card images
│   └── pages/
│       ├── navbar.php               # shared nav component
│       ├── login.php
│       ├── register.php
│       ├── dashboard.php
│       ├── budget_management.php
│       ├── add_budget.php
│       ├── update_budget.php
│       ├── expense_management.php
│       ├── add_expense.php
│       ├── update_expense.php
│       ├── category_list.php
│       ├── create_category.php
│       ├── update_category.php
│       ├── budget_report.php
│       ├── expense_report.php
│       ├── automate_mode.php
│       ├── customized_mode.php
│       └── settings.php
│
├── backend/                         # Business logic layer
│   ├── shared/
│   │   └── bootstrap.php            # DB + session + auth helpers
│   ├── auth/
│   │   ├── login.php
│   │   ├── register.php
│   │   ├── logout.php
│   │   └── reset_admin.php
│   ├── budget/
│   │   ├── get_budgets.php
│   │   ├── add_budget.php
│   │   ├── update_budget.php
│   │   └── delete_budget.php
│   ├── expense/
│   │   ├── get_expenses.php
│   │   ├── add_expense.php
│   │   ├── update_expense.php
│   │   └── delete_expense.php
│   ├── admin/
│   │   ├── get_categories.php
│   │   ├── create_category.php
│   │   ├── update_category.php
│   │   ├── delete_category.php
│   │   └── toggle_category_status.php
│   ├── reports/
│   │   ├── budget_report.php
│   │   ├── expense_report.php
│   │   └── save_income_split.php
│   └── settings/
│       └── update_settings.php
│
└── database/                        # Data layer
    ├── config.php                   # DB connection
    ├── schema.sql                   # Table definitions
    └── queries.php                  # Reusable SQL strings
```

## Entry Point
Open `frontend/pages/login.php` in your browser.

## Debugging by Service
| Issue area       | Look in                        |
|------------------|-------------------------------|
| Login/Register   | `backend/auth/`               |
| Budget CRUD      | `backend/budget/`             |
| Expense CRUD     | `backend/expense/`            |
| Categories       | `backend/admin/`              |
| Reports/Splits   | `backend/reports/`            |
| DB connection    | `database/config.php`         |
| UI/Styles        | `frontend/assets/`            |
