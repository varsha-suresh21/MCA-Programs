class BankAccount:
    
    def __init__(self,acc_no,name,acc_type,balance):
        self.acc_no=acc_no
        self.name=name
        self.acc_type=acc_type
        self.balance=balance
        
    def deposit(self,amount):
        self.balance+=amount
        print("Amount deposited successfully")
        
    def withdraw(self,amount):
        if amount<=self.balance:
            self.balance-=amount
            print("Amount withdrawn successfully")
        else:
            print("Insufficient balance")
            
    def display(self):
        print("\nAccount Details")
        print("Account Number: ",self.acc_no)
        print("Name: ",self.name)
        print("Account type: ",self.acc_type)
        print("Balance: ",self.balance)

acc_no=int(input("Enter account number: "))
name=input("Enter name: ")
acc_type=input("Enter account type: ")
balance=float(input("Enter initial balance: "))

acc=BankAccount(acc_no,name,acc_type,balance)

acc.display()

d=float(input("\nEnter amount to deposit:"))
acc.deposit(d)
print("Current Balance:",acc.balance)

w=float(input("\nEnter amount to withdraw: "))
acc.withdraw(w)
print("Current Balance: ",acc.balance)
