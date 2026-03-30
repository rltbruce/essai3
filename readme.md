# COMMANDES SQL

```sql
  ALTER TABLE users
  ADD COLUMN category ENUM('personne', 'entreprise', 'hopital') NOT NULL DEFAULT 'personne',
  ADD COLUMN society_name VARCHAR(255),
  MODIFY COLUMN gender ENUM('M', 'F', 'O') DEFAULT 'O';
```

```sql
  ALTER TABLE demandes
  ADD COLUMN beneficiary_category ENUM('personne', 'entreprise') NOT NULL;
```
```sql
  CREATE TABLE payment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    emitter_id INT,
    payment_status VARCHAR(255),
    payment_link_status VARCHAR(255),
    payment_link_id VARCHAR(255),
    created_at DATETIME,
    updated_at DATETIME,
    expired_at DATETIME
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

  ALTER TABLE demandes
  ADD COLUMN payment_id INT,
  ADD COLUMN payment_lastname VARCHAR(255),
  ADD COLUMN payment_firstname VARCHAR(255);

  ALTER TABLE demandes
  ADD CONSTRAINT fk_payment
  FOREIGN KEY (payment_id) REFERENCES payment(id);
```

# NB

Les slash sont remplacés par des tirets dans reference_id et label pour éviter les erreurs.