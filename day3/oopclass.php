<?php
class Bank {

    public $name;
    public $balance;

    function set_details($name, $balance) {
        $this->name = $name;
        $this->balance = $balance;
    }

    function deposit($amount) {
        $this->balance += $amount;
    }

    function withdraw($amount) {
        if($amount <= $this->balance) {
            $this->balance -= $amount;
        } else {
            echo "Insufficient Balance<br>";
        }
    }

    function get_details() {
        echo "Name: " . $this->name . "<br>";
        echo "Balance: " . $this->balance . "<br>";
    }
}

$account = new Bank();

$account->set_details("Shyam", 5000);

$account->deposit(2000);
$account->withdraw(1000);

$account->get_details();
?>