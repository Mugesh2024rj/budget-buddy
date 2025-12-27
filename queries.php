<?php
// Budget by category
$sql_budget = 
"SELECT 
    c.category AS category, 
    SUM(b.amount) AS totalAmountBudget, 
    c.description AS categoryDescription 
FROM 
    budget_management b 
JOIN 
    category_list c ON b.category = c.category
WHERE b.username = ?
GROUP BY b.category";

// Expense by category
$sql_expense =
"SELECT 
    c.category AS category, 
    SUM(b.amount) AS totalAmountExpense, 
    c.description AS categoryDescription 
FROM 
    expense_management b 
JOIN 
    category_list c ON b.category = c.category 
WHERE b.username = ?
GROUP BY b.category";

// Remaining budget by category
$sql_remaining_budget = 
"SELECT 
    budget.category AS category,
    (budget.totalAmountBudget - IFNULL(expense.totalAmountExpense, 0)) AS remainingBudget
FROM (
    SELECT 
        b.category, 
        SUM(b.amount) AS totalAmountBudget
    FROM 
        budget_management b 
    JOIN 
        category_list c ON b.category = c.category 
    WHERE b.username = ?
    GROUP BY 
        b.category
) AS budget
LEFT JOIN (
    SELECT 
        b.category, 
        SUM(b.amount) AS totalAmountExpense
    FROM 
        expense_management b 
    JOIN 
        category_list c ON b.category = c.category 
    WHERE b.username = ?
    GROUP BY 
        b.category
) AS expense ON budget.category = expense.category";
?>
