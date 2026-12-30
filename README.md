Mehtab Ahmad Blood Donar
A classroom web application for registering blood donors, tracking the time since their last donation, and exporting the register to CSV. Built by Mehtab Ahmad using PHP, MySQL, HTML, custom CSS and JavaScript.
Features
- Add, view and edit donor records. Confirm before deleting a record.
- Record the donor’s name, blood group, phone number, city and last donation date.
- Choose from eight ABO/Rh blood groups. JavaScript and PHP check the form, including the 11-digit phone number starting with 03 and a donation date no later than today.
- Show Eligible after 90 days or display the number of days remaining. The app uses the Asia/Karachi time zone.
- Export records and status to CSV. To preserve leading zeros in Excel, import the phone column as Text.
The 90-day rule is a classroom exercise. It does not establish medical eligibility. Use fictional records for demonstrations. This local app has no login or access controls.
Run locally with XAMPP
1. Install XAMPP and start Apache and MySQL.
2. Copy the project into C:\xampp\htdocs\donor\ so that index.php is directly inside that folder.
3. Open phpMyAdmin. From the server home page, choose Import, select database.sql and run the import. The script creates the donor_lab database and the donors table.
4. Check the PDO connection in db.php. The class setup uses localhost, database donor_lab, username root and a blank password. If you use other credentials, keep them local and out of Git.
5. Open http://localhost/donor/. The form and donor table should appear together.
The app uses local CSS and JavaScript. It needs a PHP server and a database to run. GitHub Pages alone cannot run the PHP code.
Project files
File	Responsibility
index.php	Loads the register, fetches records and prepares the edit form
db.php	Connects to MySQL through PDO
database.sql	Creates the database and table
functions.php	Validates input, escapes HTML and calculates status
header.php, footer.php	Render the page title, shared layout and credits
form.php, donor_table.php	Display the form, records and action buttons
save.php, delete.php	Insert, update and delete records
export.php	Generates the CSV download
style.css, validate.js	Provide responsive styling and browser validation
Quick checks
Try this with fictional data	Expected result
Add a donor with today’s date	The row shows 90 days left
Edit the last donation to exactly 90 days ago	The status changes to Eligible
Enter a future date or a phone starting with 04	The form rejects the entry
Select Delete, then cancel	The record stays in the table
Select Export CSV	The downloaded file includes the donor and status
If XAMPP reports an error mentioning pear/Table.php or HTML/Common.php, check that the local file is named donor_table.php and that index.php loads it with include __DIR__ . "/donor_table.php";.
Before publishing
Commit the source code and empty database schema only. Exclude real credentials, donor data, CSV exports and database backups.
