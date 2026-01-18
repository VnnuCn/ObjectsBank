<?php
// ============================================
// BANK ACCOUNT MANAGEMENT SYSTEM
// Main File: bank.php
// Created by: Rodel Vincent B. Gamboa 6DWEB
// ============================================

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include required class files
require_once 'Account.php';
require_once 'Customer.php';

// Create 4 account objects as required
$account1 = new Account("001-1234567-89", "Savings Account", 12500.75);
$account2 = new Account("001-9876543-21", "Checking Account", -2500.00);
$account3 = new Account("001-4567890-12", "Time Deposit", 50000.00);
$account4 = new Account("001-3456789-01", "Dollar Account", 1500.50);

// Store accounts in array
$accountsArray = array($account1, $account2, $account3, $account4);

// Create customer object
$customer = new Customer("Juan", "Dela Cruz", $accountsArray);

// Include header file
include 'header.php';
?>

<!-- MAIN CONTENT -->
<div class="page-container">
    <h1>Account Summary</h1>
    <h2>Customer: <?php echo $customer->getFullName(); ?></h2>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Account Number</th>
                    <th>Account Type</th>
                    <th>Balance</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customer->getAccounts() as $account): ?>
                <tr>
                    <td><?php echo $account->getAccountNumber(); ?></td>
                    <td><?php echo $account->getType(); ?></td>
                    <td class="<?php echo $account->isOverdrawn() ? 'overdrawn' : 'credit'; ?>">
                        ₱<?php echo number_format($account->getBalance(), 2); ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div class="summary-info">
        <div class="info-box">
            <h3>Account Summary</h3>
            <p>Total Accounts: <?php echo count($customer->getAccounts()); ?></p>
            <p>Last Updated: <?php echo date('F j, Y, g:i a'); ?></p>
        </div>
        
        <div class="info-box">
            <h3>Developer Information</h3>
            <p>System Developer: <strong>Rodel Vincent B. Gamboa 6DWEB</strong></p>
            <p>Project: Bank Account Management System</p>
        </div>
    </div>
</div>

<?php
// Include footer file
include 'footer.php';
?>