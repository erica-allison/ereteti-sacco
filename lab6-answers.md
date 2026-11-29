# Lab 6 Answers
Erica Allison
226906
1. Why should database queries use prepared statements?
Prepared statements protect the system against SQL injection. They separate SQL commands from the data entered by users, making database operations safer and more reliable.

2. Why is server-side validation important?
Server-side validation checks information before it is saved in the database. It prevents incorrect or invalid data from being recorded, even if someone bypasses the browser's validation.

3. Why should a delivery be updated instead of deleted when it is rejected?
A rejected delivery should remain in the system because it provides a record of what happened to the farmer's milk. Updating its accepted status to No maintains accurate records and accountability.

4. Why should the system use POST for deleting records?
POST is more suitable for deleting records because deletion changes information in the database. Using POST helps prevent accidental deletion through a normal link or URL.