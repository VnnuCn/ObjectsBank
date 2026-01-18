<?php
/**
 * Account Class for Bank Management System
 * Created by: Rodel Vincent B. Gamboa 6DWEB
 * Location: Root directory (Mod4/)
 */

class Account {
    private $accountNumber;
    private $type;
    private $balance;
    
    public function __construct($accountNumber, $type, $balance) {
        $this->accountNumber = $accountNumber;
        $this->type = $type;
        $this->balance = $balance;
    }
    
    public function getAccountNumber() {
        return $this->accountNumber;
    }
    
    public function getType() {
        return $this->type;
    }
    
    public function getBalance() {
        return $this->balance;
    }
    
    public function isOverdrawn() {
        return $this->balance < 0;
    }
}
?>