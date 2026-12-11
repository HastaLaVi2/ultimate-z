# Database changes between versions

`_classes/zUpdate.php` runs, after copying the new files, every `<version>.php` here that is newer than the
installed version and not newer than the new one, in order.

A file returns either an array of SQL statements or a function that gets the database:

```php
<?php
return array(
    "ALTER TABLE `zPages` ADD COLUMN `note` text NOT NULL DEFAULT ''",
);
```

```php
<?php
return function ($db) {
    if (!$db->select("SHOW COLUMNS FROM `zPages` LIKE 'note'")) {
        $db->execute("ALTER TABLE `zPages` ADD COLUMN `note` text NOT NULL DEFAULT ''");
    }
};
```

Write them so they can run twice without harm. Add the same change to `_setup/schema.php` for new installations.
