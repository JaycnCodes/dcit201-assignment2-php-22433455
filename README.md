# dcit201-assignment2-php-22433455

Question 1 Output:

PS C:\Users\Kawuk\PhpstormProjects\dcit201-assignment2-php-22433455\q1-encapsulation> C:\xampp\php\php.exe index.php
Name: Ama Mensah
Add DCIT 201 (85): bool(true)
Add DCIT 203 (76.5): bool(true)
Add CBAS 210 (49): bool(true)
Score 105: bool(false)
Duplicate course: bool(false)
Bad code 'dcit201' : bool(false)
Courses: 3
Average: 70.17
DCIT 201 => A
DCIT 203 => B+
CBAS 210 => E
Empty name rejected: Student name cannot be empty
Bad ID rejected: Student ID must be 8 digits
Private access blocked:  Cannot access private property StudentRecord::$scores
Readonly blocked:  Cannot modify readonly property StudentRecord::$studentId

Question 2 output:
PS C:\Users\Kawuk\PhpstormProjects\dcit201-assignment2-php-22433455\q2-inheritance> C:\xampp\php\php.exe index.php
Cindy Rice 5kg (FD-001) - GHS 120.00 - Expires: 2027-05-01
Voltic Minereal Water 1L (FD-002) - GHS 18.50 - Expires: 2026-10-01
Tactile LED Keyboard (EL-001) - GHS 150.00 - Warranty: 12 months
Samsung A15 (EL-100) - GHS 1,200.00 - Warranty: 24 months - Storage: 128GB
Rice expired? bool(false)
Water expired? bool(true)

Applying 10% discount to the phone:
Samsung A15 (EL-100) - GHS 1,080.00 - Warranty: 24 months - Storage: 128GB

Phone instanceof SmartPhone: bool(true)
Phone instanceof ElectronicItem: bool(true)
Phone instanceof Product: bool(true)
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product

Question 2 error:
Fatal error: Cannot override final method Product::getSku() in C:\Users\Kawuk\PhpstormProjects\dcit201-assignment2-php-22433455\q2-inheritance\FoodItem.php on line 23
Stack trace:
#0 C:\Users\Kawuk\PhpstormProjects\dcit201-assignment2-php-22433455\q2-inheritance\index.php(5): require_once()
#1 {main}


Question 3 output:
PS C:\Users\Kawuk\PhpstormProjects\dcit201-assignment2-php-22433455\q3-polymorphism> C:\xampp\php\php.exe index.php
Amount: GHS 200.00 | Method: Mobile Money (MTN 0245567219) | Fee: GHS 2.00 |  Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1732 | Fee: GHS 5.00 |  Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 |  Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 |  Total: GHS 203.50

Total Fees:GHS 10.50

Invalid number rejected: Phone must be 10 digits starting with 0.