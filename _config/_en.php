<?php

/**
 * Copyright since 2021 the ultimate z and Contributors
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/OSL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@theultimatez.com so we can send you a copy immediately.
 *
 */
if (strpos("$_SERVER[REQUEST_URI]", "_en.php") !== false) {
    header("location: index.php");
}

# INFORMATION DESK
$lang["Connection is successful."] = "Connection is successful.";
$lang["Cannot connect to database."] = "Cannot connect to database.";
$lang["Operation failed while trying to login."] = "Operation failed while trying to login.";
$lang["The information is missing."] = "The information is missing.";
$lang["Passwords do not match."] = "Passwords do not match.";
$lang["A user with the exact name provided already exists."] = "A user with the exact name provided already exists.";
$lang["A site with the exact name provided already exists."] = "A site with the exact name provided already exists.";
$lang["The user does not exists."] = "The user does not exists.";
$lang["Please enter a username."] = "Please enter a username.";
$lang["Please enter a name."] = "Please enter a name.";
$lang["Please enter a surname."] = "Please enter a surname.";
$lang["Please enter an email."] = "Please enter an email.";
$lang["Please enter a password."] = "Please enter a password.";
$lang["Please enter password again."] = "Please enter password again.";
$lang["Please enter a site name."] = "Please enter a site name.";
$lang["Please enter a date."] = "Please enter a date.";
$lang["Please choose a rank."] = "Please choose a rank.";
$lang["Please fill out the field."] = "Please fill out the field.";
$lang["Wrong password."] = "Wrong password.";
$lang["Your message was sent, we will be back to you on that shortly."] = "Your message was sent, we will be back to you on that shortly.";
$lang["Change has failed."] = "Change has failed.";
$lang["Change has been made."] = "Change has been made.";
$lang["Please refresh the page."] = "Please refresh the page.";
$lang["Page created."] = "Page created.";
$lang["Page deleted."] = "Page deleted.";
$lang["Page sort updated."] = "Page sort updated.";
$lang["Category created."] = "Category created.";
$lang["Category deleted."] = "Category deleted.";
$lang["Now go to the edit page."] = "Now go to the edit page.";
$lang["Please fill in the fields."] = "Please fill in the fields.";
$lang["Don't you have an account yet?"] = "Don't you have an account yet?";
$lang["Your message has been sent."] = "Your message has been sent.";
$lang["Your message could not been sent. Mailer Error: "] = "Your message could not been sent. Mailer Error: ";
$lang["Your message could not been sent."] = "Your message could not been sent.";

# MEDIA ISSUES
$lang["File is not an image nor a video."] = "File is not an image nor a video.";
$lang["Sorry, your file is too large."] = "Sorry, your file is too large.";
$lang["Sorry, only JPG, JPEG, PNG, GIF, MP4 & M4V files are allowed."] = "Sorry, only JPG, JPEG, PNG, GIF, MP4 & M4V files are allowed.";
$lang["There was an error uploading your file."] = "There was an error uploading your file.";
$lang["File has been deleted."] = "File has been deleted.";
$lang["There was an error deleting your file."] = "There was an error deleting your file.";
$lang["Delete File"] = "Delete File";
$lang["Are you sure you want to delete this file?"] = "Are you sure you want to delete this file?";

# GENERAL
$lang["Hello"] = "Hello";
$lang["All"] = "All";
$lang["Menu"] = "Menu";
$lang["Layouts"] = "Layouts";
$lang["Error"] = "Error";
$lang["View"] = "View";
$lang["Advanced"] = "Advanced";
$lang["Develop"] = "Develop";
$lang["Button"] = "Button";
$lang["Link"] = "Link";
$lang["to"] = "to";
$lang["Copyright"] = "Copyright";
$lang["All rights reserved."] = "All rights reserved.";
$lang["Information"] = "Information";
$lang["Warning!"] = "Warning!";
$lang["See All"] = "See All";
$lang["Copy"] = "Copy";
$lang["Sort by"] = "Sort by";
$lang["Load More"] = "Load More";

# zSETUP
$lang["or"] = "or";
$lang["Setup."] = "Setup.";
$lang["Choose a language to start."] = "Choose a language to start.";
$lang["Input your data to create your own control panel."] = "Input your data to create your own control panel.";
$lang["Input your data to log in your own control panel."] = "Input your data to log in your own control panel.";
$lang["Thanks for choosing"] = "Thanks for choosing";
$lang["ultimate Z."] = "ultimate Z.";
$lang["Test your database connection."] = "Test your database connection.";
$lang["I have a database"] = "I have a database";
$lang["I do not have a database"] = "I do not have a database";
$lang["Go Back"] = "Go Back";
$lang["Continue"] = "Continue";
$lang["Database created."] = "Database created.";
$lang["Database could not created."] = "Database could not created.";
$lang["Create tables."] = "Create tables.";
$lang["Tables created."] = "Tables created.";
$lang["Tables could not created."] = "Tables could not created.";
$lang["Enter a database name."] = "Enter a database name.";
$lang["Database already exists."] = "Database already exists.";
$lang["Connection cannot be established with this user."] = "Connection cannot be established with this user.";
$lang["Site created."] = "Site created.";

# zFORM
$lang["Username"] = "Username";
$lang["Name"] = "Name";
$lang["Surname"] = "Surname";
$lang["Email"] = "Email";
$lang["Password"] = "Password";
$lang["Confirm Password"] = "Confirm Password";
$lang["Old Password"] = "Old Password";
$lang["New Password"] = "New Password";
$lang["Rank"] = "Rank";
$lang["Create"] = "Create";
$lang["Keep me logged in"] = "Keep me logged in";
$lang["Log in"] = "Log in";
$lang["Log out"] = "Log out";
$lang["Sign Up"] = "Sign Up";
$lang["Site name"] = "Site name";
$lang["Save"] = "Save";
$lang["Send"] = "Send";
$lang["Reset"] = "Reset";
$lang["Check"] = "Check";
$lang["Accept"] = "Accept";
$lang["Close"] = "Close";
$lang["Submit"] = "Submit";
$lang["Category..."] = "Category...";
$lang["Choose..."] = "Choose...";
$lang["Search..."] = "Search...";
$lang["Type your message"] = "Type your message";
$lang["Forgot your password?"] = "Forgot your password?";
$lang["Remember your account?"] = "Remember your account?";
$lang["Host"] = "Host";
$lang["Database"] = "Database";
$lang["New Database"] = "Database";
$lang["Category"] = "Category";
$lang["Update"] = "Update";
$lang["Number"] = "Number";
$lang["Option"] = "Option";
$lang["Date"] = "Date";
$lang["Dates"] = "Dates";
$lang["Daterange"] = "Daterange";
$lang["Value"] = "Value";
$lang["Options"] = "Options";
$lang["Multiple"] = "Multiple";
$lang["Currency"] = "Currency";
$lang["National ID"] = "National ID";
$lang["Phone"] = "Phone";
$lang["Cancel"] = "Cancel";
$lang["Ok"] = "Ok";
$lang["Clean dates"] = "Clean dates";
$lang["Select all"] = "Select all";
$lang["Deselect all"] = "Deselect all";

# zLOGIN
$lang["Log in with your data that you entered during installation."] = "Log in with your data that you entered during installation.";

# zFORGOT
$lang["Forgot Password"] = "Forgot Password";
$lang["Input your email and we will send you reset password link."] = "Input your email and we will send you reset password link.";
$lang["Enter a new password for your account."] = "Enter a new password for your account.";
$lang["A renew link has been sent to your e-mail."] = "A renew link has been sent to your e-mail.";
$lang["Message could not be sent. Mailer Error: "] = "Message could not be sent. Mailer Error: ";
$lang["You are using unauthorised ultimate Z account. Please contact your provider."] = "You are using unauthorised ultimate Z account. Please contact your provider.";
$lang["No account found for this e-mail."] = "No account found for this e-mail.";
$lang["Password updated."] = "Password updated.";
$lang["Password Renew Link"] = "Password Renew Link";
$lang["You requested to change your password, if this is not your doing, you can dismiss this e-mail."] = "You requested to change your password, if this is not your doing, you can dismiss this e-mail.";
$lang["Click here"] = "Click here";
$lang["to change your password"] = "to change your password";

# zDASHBOARD
$lang["Welcome to the ultimate Z!"] = "Welcome to the ultimate Z!";
$lang["Total Page Views"] = "Total Page Views";
$lang["Total Users"] = "Total Users";
$lang["Total Pages"] = "Total Pages";
$lang["Visits"] = "Visits";
$lang["Views by Pages"] = "Views by Pages";
$lang["Total Views by Period"] = "Total Views by Period";

# zSETTINGS
$lang["Change Rank"] = "Change Rank";
$lang["Change Username"] = "Change Username";
$lang["Change Name"] = "Change Name";
$lang["Change Password"] = "Change Password";
$lang["Change Language"] = "Change Language";
$lang["Change Email"] = "Change Email";
$lang["Change Avatar"] = "Change Avatar";
$lang["Select Language"] = "Select Language";
$lang["Site Settings"] = "Site Settings";
$lang["Site Name"] = "Site Name";
$lang["Enable site"] = "Enable site";
$lang["Disable site"] = "Disable site";
$lang["This option will determine whether your website should be open to the internet or not. If this is disabled, the system will recognise your IP and let you see the website, but others will not."] = "This option will determine whether your website should be open to the internet or not. If this is disabled, the system will recognise your IP and let you see the website, but others will not.";
$lang["404 Error Page"] = "404 Error Page";
$lang["Enable 404 error page"] = "Enable 404 error page";
$lang["Disable 404 error page"] = "Disable 404 error page";
$lang["This option will determine whether your website should display a 404 error page, or redirect to homepage when an unknown url entered."] = "This option will determine whether your website should display a 404 error page, or redirect to homepage when an unknown url entered.";
$lang["Enable or Disable Languages on Frontend"] = "Enable or Disable Languages on Frontend";
$lang["Software Update"] = "Software Update";
$lang["Please make sure you are accepting any possible errors when you update the software."] = "Please make sure you are accepting any possible errors when you update the software.";
$lang["Updating"] = "Updating";
$lang["Please wait, your ultimate Z is upping..."] = "Please wait, your ultimate Z is upping...";
$lang["Are you sure you want to update ultimate Z?"] = "Are you sure you want to update ultimate Z?";
$lang["E-commerce Options"] = "E-commerce Options";
$lang["If this is to be an e-commerce network, enable the switch."] = "If this is to be an e-commerce network, enable the switch.";
$lang["Enable e-commerce settings"] = "Enable e-commerce settings";
$lang["Disable e-commerce settings"] = "Disable e-commerce settings";
$lang["Select Login Type for ultimate Z"] = "Select Login Type for ultimate Z";
$lang["Select a Type"] = "Select a Type";
$lang["Name and Surname"] = "Name and Surname";
$lang["Date Format"] = "Date Format";
$lang["European Format"] = "European Format";
$lang["American Format"] = "American Format";
$lang["E-commerce Type"] = "E-commerce Type";
$lang["Form Settings"] = "Form Settings";
$lang["Number Format"] = "Number Format";
$lang["Thousands Separator"] = "Thousands Separator";
$lang["Decimals"] = "Decimals";
$lang["Decimal Point"] = "Decimal Point";
$lang["Pagination Type"] = "Pagination Type";
$lang["Infinite scroll"] = "Infinite scroll";
$lang["Pagination"] = "Pagination";
$lang["Caches have been cleared."] = "Caches have been cleared.";
$lang["Clear Caches"] = "Clear Caches";
$lang["This action will erase all caches from your website."] = "This action will erase all caches from your website.";
$lang["Time & Number Options"] = "Time & Number Options";

# zPAGE EDIT
$lang["View Page"] = "View Page";
$lang["Page List"] = "Page List";
$lang["Sort by Category"] = "Sort by Category";
$lang["Sort"] = "Sort";
$lang["Template"] = "Template";
$lang["Choose a Template"] = "Choose a Template";
$lang["Edit"] = "Edit";
$lang["Editing page:"] = "Editing page:";
$lang["Add New Page"] = "Add New Page";
$lang["Title"] = "Title";
$lang["Text"] = "Text";
$lang["URL with / at start"] = "URL with / at start";
$lang["Holders"] = "Holders";
$lang["Add a New Holder"] = "Add a New Holder";
$lang["Delete"] = "Delete";
$lang["Delete Page"] = "Delete Page";
$lang["Seperate each category with comma"] = "Seperate each category with comma";
$lang["Are you sure you want to delete this page?"] = "Are you sure you want to delete this page?";
$lang["Delete Holder"] = "Delete Holder";
$lang["Are you sure you want to delete this holder?"] = "Are you sure you want to delete this holder?";
$lang["Meta Description"] = "Meta Description";
$lang["If you do not enter a meta description, the first text on the page will be used."] = "If you do not enter a meta description, the first text on the page will be used.";
$lang["Block"] = "Block";
$lang["Subpage"] = "Subpage";
$lang["Not a subpage."] = "Not a subpage.";
$lang["Uncheck this switch, if you want this page to be a subpage of another."] = "Uncheck this switch, if you want this page to be a subpage of another.";
$lang["Status"] = "Status";
$lang["Page status"] = "Page status";
$lang["Determine whether the page should active or not."] = "Determine whether the page should active or not.";
$lang["Hide upload panel."] = "Hide upload panel.";
$lang["Click to upload your media."] = "Click to upload your media.";
$lang["Please enter a valid page url."] = "Please enter a valid page url.";
$lang["A page with the same url already exists."] = "A page with the same url already exists.";
$lang["Variations"] = "Variations";
$lang["Save and edit the page"] = "Save and edit the page";
$lang["Save and add a new page"] = "Save and add a new page";

# zCATEGORY EDIT
$lang["Category List"] = "Category List";
$lang["Add New Category"] = "Add New Category";
$lang["Editing category:"] = "Editing category:";
$lang["Delete Category"] = "Delete Category";
$lang["Are you sure you want to delete this category?"] = "Are you sure you want to delete this category?";

# zDATABASE
$lang["Table"] = "Table";
$lang["Number of Rows"] = "Number of Rows";

# zUSER
$lang["Add a User"] = "Add a User";
$lang["Delete User"] = "Delete User";
$lang["Are you sure you want to delete this user?"] = "Are you sure you want to delete this user?";
$lang["My Addresses"] = "My Addresses";
$lang["Add New Address"] = "Add New Address";
$lang["Edit Address"] = "Edit Address";
$lang["Address Name"] = "Address Name";
$lang["Address Line 1"] = "Address Line 1";
$lang["Address Line 2"] = "Address Line 2";
$lang["Country"] = "Country";
$lang["City"] = "City";
$lang["Zip Code"] = "Zip Code";
$lang["Delete Address"] = "Delete Address";
$lang["Are you sure you want to delete this address?"] = "Are you sure you want to delete this address?";
$lang["Profile Settings"] = "Profile Settings";

# zFAVICON
$lang["Desktop Browsers"] = "Desktop Browsers";
$lang["Search Engines"] = "Search Engines";
$lang["Normal Theme"] = "Normal Theme";
$lang["Dark Theme"] = "Dark Theme";
$lang["Use the original image."] = "Use the original image.";
$lang["Add margins and background."] = "Add margins and background.";
$lang["Background"] = "Background";
$lang["Background Radius"] = "Background Radius";
$lang["Image Size"] = "Image Size";
$lang["iOS Icon"] = "iOS Icon";
$lang["iPhone and iPad users can pin your web site on their home screen. The link looks like a native app."] = "iPhone and iPad users can pin your web site on their home screen. The link looks like a native app.";
$lang["Android Chrome Icon"] = "Android Chrome Icon";
$lang["Add to Homescreen is a also a feature of Android Chrome."] = "Add to Homescreen is a also a feature of Android Chrome.";
$lang["Apply a slight drop shadow."] = "Apply a slight drop shadow.";
$lang["Windows 8 and 10 Icon"] = "Windows 8 and 10 Icon";
$lang["Windows 8 and 10 users can pin your web site on their start menu."] = "Windows 8 and 10 users can pin your web site on their desktop.";
$lang["Preferably, choose one suggested for the Windows Metro UI."] = "Preferably, choose one suggested for the Windows Metro UI.";
$lang["Use white logo, for transparent background logos."] = "Use white logo, for transparent background logos.";
$lang["macOS Safari Icon"] = "macOS Safari Icon";
$lang["Safari implements pinned tabs and takes advantage of the MacBook Touch Bar. This feature relies on an SVG icon."] = "Safari implements pinned tabs and takes advantage of the MacBook Touch Bar. This feature relies on an SVG icon.";
$lang["Pinned Tab, No Focus"] = "Pinned Tab, No Focus";
$lang["Pinned Tab, With Focus"] = "Pinned Tab, With Focus";
$lang["Touch Bar"] = "Touch Bar";
$lang["Theme Color"] = "Theme Color";
$lang["Creating Files"] = "Creating Files";
$lang["Wait until your files created..."] = "Wait until your files created...";

# zHOLDERS
$lang["Holders List"] = "Holders List";
$lang["Add New Holder"] = "Add New Holder";
$lang["Edit Holder"] = "Edit Holder";
$lang["Partials"] = "Partials";
$lang["Partial Type"] = "Partial Type";
$lang["Partial Name"] = "Partial Name";
$lang["Input"] = "Input";
$lang["Image"] = "Image";
$lang["Images"] = "Images";
$lang["Checklist"] = "Checklist";
$lang["Feature"] = "Feature";
$lang["Feature List"] = "Feature List";
$lang["Empty"] = "Empty";

# zMEDIA
$lang["Create New Folder"] = "Create New Folder";
$lang["Size"] = "Size";
$lang["Modified"] = "Modified";
$lang["Permissions"] = "Permissions";
$lang["upload files"] = "upload files";
$lang["create folder"] = "create folder";
$lang["copy"] = "copy";
$lang["cut"] = "cut";
$lang["paste"] = "paste";
$lang["download"] = "download";
$lang["rename"] = "rename";
$lang["delete"] = "delete";
$lang["This folder is empty."] = "This folder is empty.";
$lang["Hidden drive"] = "Hidden drive";
$lang["File or directory not found."] = "File or directory not found.";
$lang["Forbidden"] = "Forbidden";
$lang["XSRF Failure"] = "XSRF Failure";
$lang["Not a directory."] = "Not a directory.";
$lang["File with the same name already exists on this folder."] = "File with the same name already exists on this folder.";
$lang["Files of this type are not allowed."] = "Files of this type are not allowed.";
$lang["Enter a New Name"] = "Enter a New Name";
$lang["Files successfully copied."] = "Files successfully copied.";
$lang["Files successfully cut."] = "Files successfully cut.";
$lang["Preview"] = "Preview";

# zBUILDS
$lang["Installed Builds"] = "Installed Builds";
$lang["Install a Build"] = "Install a Build";
$lang["Installed Scripts"] = "Installed Scripts";
$lang["Please wait, do not close this window."] = "Please wait, do not close this window.";

# zCOMMERCE
if (isset($z) && isset($z->eCommerce_type)) {
    $lang["Product"] = $z->eCommerce_type == "product" ? "Product" : "Reservation";
    $lang["Products"] = $z->eCommerce_type == "product" ? "Products" : "Reservations";
    $lang["product"] = $z->eCommerce_type == "product" ? "product" : "reservation";
    $lang["products"] = $z->eCommerce_type == "product" ? "products" : "reservations";
    $lang["Order"] = $z->eCommerce_type == "product" ? "Order" : "Reservation";
    $lang["Orders"] = $z->eCommerce_type == "product" ? "Orders" : "Reservations";
    $lang["order"] = $z->eCommerce_type == "product" ? "order" : "reservation";
    $lang["orders"] = $z->eCommerce_type == "product" ? "orders" : "reservations";
    $lang["This is a product page"] = "This is a " . $lang["product"] . " page";
    $lang["Determine whether the page is a product page or not."] = "Determine whether the page is a " . $lang["product"] . " page or not.";
    $lang["Product Features List"] = $lang["product"] . " Features List";
    $lang["Check this, if you want your product to be available when its status set to this."] = "Check this, if you want your " . $lang["product"] . " to be available when its status set to this.";
    $lang["This product is available."] = "This " . $lang["product"] . " is available.";
    $lang["This product is not available."] = "This " . $lang["product"] . " is not available.";
    $lang["Product Details"] = $lang["Product"] . " Details";
    $lang["My Orders"] = "My " . ucfirst($lang["orders"]);
    $lang["Order Date"] = $lang["Order"] . " Date";
    $lang["Order Summary"] = $lang["Order"] . " Summary";
    $lang["Your order has been made."] = "Your " . $lang["product"] . " has been made.";
    $lang["Go to your orders."] = "Go to your " . $lang["orders"];
    $lang["Make order"] = "Make " . $lang["Order"];
    $lang["Product List"] = $lang["Product"] . " List";
    $lang["Delete Order"] = "Delete " . $lang["Order"];
    $lang["Are you sure you want to delete this order?"] = "Are you sure you want to delete this " . $lang["order"] . "?";
    $lang["Order deleted."] = $lang["Order"] . " deleted.";
    $lang["Maximum Products Per Page"] = "Maximum " . $lang["Product"] . " Per Page";
    $lang["Total Orders"] = "Total " . ucfirst($lang["orders"]);
    $lang["Total Orders by Day"] = "Total " . ucfirst($lang["orders"]) . " by Day";
    $lang["Latest Orders"] = "Latest " . ucfirst($lang["orders"]);
    $lang["This is an all-products page"] = "This is an all-" . $lang["products"] . " page";
    $lang["Determine if the page has a list of products content, to get the necessary functions working from the serverside."] = "Determine if the page has a list of " . $lang["products"] . " content, to get the necessary functions working from the serverside.";
}
$lang["Product*"] = "Product";
$lang["Reservation*"] = "Reservation";
$lang["E-commerce"] = "E-commerce";
$lang["Add New Feature"] = "Add New Feature";
$lang["Edit Feature"] = "Edit Feature";
$lang["Feature Type"] = "Feature Type";
$lang["Delete Feature"] = "Delete Feature";
$lang["Are you sure you want to delete this feature?"] = "Are you sure you want to delete this feature?";
$lang["Feature created."] = "Feature created.";
$lang["Feature deleted."] = "Feature deleted.";
$lang["Feature sort updated."] = "Feature sort updated.";
$lang["Currency Symbol"] = "Currency Symbol";
$lang["Status List"] = "Status List";
$lang["Add New Status"] = "Add New Status";
$lang["Edit Status"] = "Edit Status";
$lang["Delete Status"] = "Delete Status";
$lang["Are you sure you want to delete this status?"] = "Are you sure you want to delete this status?";
$lang["Status created."] = "Status created.";
$lang["Status deleted."] = "Status deleted.";
$lang["Payment Plan"] = "Payment Plan";
$lang["Price Left on Entrance"] = "Price Left on Entrance";
$lang["Night"] = "Night";
$lang["Total Price"] = "Total Price";
$lang["Proceed to Payment"] = "Proceed to Payment";
$lang["Payment Date"] = "Payment Date";
$lang["Visiting Dates"] = "Visiting Dates";
$lang["Payment Details"] = "Payment Details";
$lang["Your Address"] = "Your Address";
$lang["Your E-mail"] = "Your E-mail";
$lang["Your National ID"] = "Your National ID";
$lang["Payment Method"] = "Payment Method";
$lang["Successful"] = "Successful";
$lang["View Details"] = "View Details";
$lang["Filters"] = "Filters";
$lang["Showing results for:"] = "Showing results for:";
$lang["Customer"] = "Customer";
$lang["Customer Information"] = "Customer Information";
$lang["Price 1"] = "Total Price";
$lang["Price 2"] = "Price Left";
$lang["Card Number"] = "Card Number";
$lang["Expiration"] = "Expiration";
$lang["Security Code"] = "Security Code";
$lang["Make Your Payment"] = "Make Your Payment";
$lang["Edit Payment Method"] = "Edit Payment Method";
$lang["Send Payment Information"] = "Send Payment Information";
$lang["Link copied."] = "Link copied.";
$lang["Mail has been sent."] = "Mail has been sent.";
$lang["Thank you for your interest in us. Here's your down-payment information. If this is not your doing, you can dismiss this e-mail."] = "Thank you for your interest in us. Here's your down-payment information. If this is not your doing, you can dismiss this e-mail.";
$lang["to make your payment"] = "to make your payment";
$lang["Your Payment Information"] = "Your Payment Information";
$lang["Select a Bank"] = "Select a Bank";
$lang["Store Number"] = "Store Number";
$lang["API User"] = "API User";
$lang["API User Password"] = "API User Password";
$lang["Payment Model"] = "Payment Model";
$lang["Store Key"] = "Store Key";
$lang["Bank Number"] = "Bank Number";

# SCRIPT: simple-datatables
$lang["This is an all-products page"] = "entries per page";
$lang["Showing [start] to [end] of [rows] entries"] = "Showing [start] to [end] of [rows] entries";
$lang["No entries found"] = "No entries found";

# DATABASE / RUN QUERIES
$lang["You do not have permission."] = "You do not have permission.";
$lang["Insert table…"] = "Insert table…";
$lang["History"] = "History";
$lang["Ctrl + Enter runs the query. Separate several statements with ;"] = "Ctrl + Enter runs the query. Separate several statements with ;";
$lang["Run"] = "Run";
$lang["Clear"] = "Clear";
$lang["rows"] = "rows";
$lang["first rows shown"] = "first rows shown";
$lang["rows affected"] = "rows affected";
$lang["last insert id"] = "last insert id";
$lang["Statement"] = "Statement";
$lang["This query changes or deletes data. Run it?"] = "This query changes or deletes data. Run it?";
$lang["No rows."] = "No rows.";
$lang["Table not found."] = "Table not found.";
$lang["Tables of ultimate Z cannot be deleted."] = "Tables of ultimate Z cannot be deleted.";
$lang["Table dropped."] = "Table dropped.";
$lang["tables"] = "tables";
$lang["Engine"] = "Engine";
$lang["Collation"] = "Collation";
$lang["View / Edit"] = "View / Edit";
$lang["Query"] = "Query";
$lang["This table and all of its rows will be deleted. Type the table name to confirm:"] = "This table and all of its rows will be deleted. Type the table name to confirm:";
$lang["The table name does not match."] = "The table name does not match.";
$lang["Add Row"] = "Add Row";
$lang["Edit Row"] = "Edit Row";
$lang["This table has no primary key: a row is matched by all of its values, and only the first match is changed."] = "This table has no primary key: a row is matched by all of its values, and only the first match is changed.";
$lang["Delete this row?"] = "Delete this row?";
$lang["empty = automatic"] = "empty = automatic";
$lang["binary, not editable"] = "binary, not editable";
$lang["Row added."] = "Row added.";
$lang["Row deleted."] = "Row deleted.";
$lang["Code Editor"] = "Code Editor";
$lang["Templates"] = "Templates";
$lang["File"] = "File";
$lang["Code"] = "Code";
$lang["Main Layout"] = "Main Layout";
$lang["Edit Code"] = "Edit Code";
$lang["file not found"] = "file not found";
$lang["Only the first rows are listed:"] = "Only the first rows are listed:";

# e-mail and updates (0.4.6)
$lang["No release of ultimate Z is published on GitHub yet."] = "No release of ultimate Z is published on GitHub yet.";
$lang["The signature of the package is not valid. Nothing was installed."] = "The signature of the package is not valid. Nothing was installed.";
$lang["This link is not valid or has expired."] = "This link is not valid or has expired.";
$lang["Change my password"] = "Change my password";
$lang["ultimate Z %s is available. You have %s."] = "ultimate Z %s is available. You have %s.";
$lang["ultimate Z is updated from %s to %s."] = "ultimate Z is updated from %s to %s.";
$lang["ultimate Z is up to date."] = "ultimate Z is up to date.";
$lang["Test e-mail"] = "Test e-mail";
$lang["The e-mail settings of your site work."] = "The e-mail settings of your site work.";
$lang["A test e-mail has been sent to %s."] = "A test e-mail has been sent to %s.";
$lang["Installed version"] = "Installed version";
$lang["Updates come from the signed releases of ultimate Z on GitHub. Your theme, uploads and settings are kept, and the replaced files are backed up in _config/update."] = "Updates come from the signed releases of ultimate Z on GitHub. Your theme, uploads and settings are kept, and the replaced files are backed up in _config/update.";
$lang["Check for updates"] = "Check for updates";
$lang["E-mail"] = "E-mail";
$lang["The SMTP server that sends the e-mails of your site (password renewal, orders). Without a server, the mail function of your hosting is used."] = "The SMTP server that sends the e-mails of your site (password renewal, orders). Without a server, the mail function of your hosting is used.";
$lang["SMTP Server"] = "SMTP Server";
$lang["Port"] = "Port";
$lang["None"] = "None";
$lang["Saved, leave empty to keep it"] = "Saved, leave empty to keep it";
$lang["Sender E-mail"] = "Sender E-mail";
$lang["Sender Name"] = "Sender Name";
$lang["Send a test e-mail to me"] = "Send a test e-mail to me";

# template folders (0.4.7)
$lang["Each template is a folder in _templates. Give it a name you can recognise; the folder is renamed with it."] = "Each template is a folder in _templates. Give it a name you can recognise; the folder is renamed with it.";
$lang["Folder"] = "Folder";
$lang["Rename"] = "Rename";
$lang["You do not have permission for this."] = "You do not have permission for this.";
$lang["Use 2-40 small letters, numbers, \"-\" or \"_\", starting with a letter."] = "Use 2-40 small letters, numbers, \"-\" or \"_\", starting with a letter.";
$lang["A folder with this name already exists."] = "A folder with this name already exists.";
$lang["The folder cannot be renamed. Give the web server write permission to _templates."] = "The folder cannot be renamed. Give the web server write permission to _templates.";
$lang["The folder cannot be created."] = "The folder cannot be created.";
$lang["The folder name cannot be saved."] = "The folder name cannot be saved.";

# default site theme (0.4.7)
$lang["Add an address on your account page first."] = "Add an address on your account page first.";
$lang["Address"] = "Address";
$lang["Address (line 2)"] = "Address (line 2)";
$lang["Addresses"] = "Addresses";
$lang["Already a member?"] = "Already a member?";
$lang["Buy now"] = "Buy now";
$lang["Check-in"] = "Check-in";
$lang["Check-out"] = "Check-out";
$lang["Checkout"] = "Checkout";
$lang["Choose a product first."] = "Choose a product first.";
$lang["Complete"] = "Complete";
$lang["Create an account"] = "Create an account";
$lang["Favorite"] = "Favorite";
$lang["Forgot"] = "Forgot";
$lang["Home, Work …"] = "Home, Work …";
$lang["Log in to see your orders."] = "Log in to see your orders.";
$lang["Make a reservation"] = "Make a reservation";
$lang["Message"] = "Message";
$lang["My Account"] = "My Account";
$lang["New"] = "New";
$lang["New Address"] = "New Address";
$lang["New message from the website"] = "New message from the website";
$lang["No details yet."] = "No details yet.";
$lang["No payment method is active."] = "No payment method is active.";
$lang["Payment"] = "Payment";
$lang["Place the order"] = "Place the order";
$lang["Price"] = "Price";
$lang["Profile"] = "Profile";
$lang["See more"] = "See more";
$lang["Send the link"] = "Send the link";
$lang["Thank you!"] = "Thank you!";
$lang["Total"] = "Total";
$lang["Welcome back. Log in to see your orders and your account."] = "Welcome back. Log in to see your orders and your account.";
$lang["Write your e-mail address. We send you a link to choose a new password."] = "Write your e-mail address. We send you a link to choose a new password.";
$lang["You have no orders yet."] = "You have no orders yet.";
$lang["You have no saved addresses."] = "You have no saved addresses.";
$lang["Your Details"] = "Your Details";
$lang["Your payment has been received."] = "Your payment has been received.";
$lang["an account"] = "an account";
$lang["failed"] = "failed";
$lang["not found"] = "not found";
$lang["or continue as a new customer:"] = "or continue as a new customer:";
$lang["password"] = "password";
$lang["your order"] = "your order";
$lang["your password?"] = "your password?";
$lang["Site Theme"] = "Site Theme";
$lang["Use as site theme"] = "Use as site theme";
$lang["Template not found."] = "Template not found.";
$lang["The site theme is used by the account pages; the pages that used the old site theme move to it."] = "The site theme is used by the account pages; the pages that used the old site theme move to it.";
$lang["Membership"] = "Membership";
$lang["Visitors can sign up, log in and see their account on the site. The account link appears in the menu of the site."] = "Visitors can sign up, log in and see their account on the site. The account link appears in the menu of the site.";
$lang["Enable membership"] = "Enable membership";
$lang["Disable membership"] = "Disable membership";

# Applications (0.4.8)
$lang["App Store"] = "App Store";
$lang["Applications"] = "Applications";
$lang["Manage the applications in your admin panel."] = "Manage the applications in your admin panel.";
$lang["Required application"] = "Required application";
$lang["Enable"] = "Enable";
$lang["Disable"] = "Disable";
$lang["Enabled"] = "Enabled";
$lang["Disabled"] = "Disabled";
$lang["Application not found."] = "Application not found.";
$lang["This application is required."] = "This application is required.";
$lang["Dashboard"] = "Dashboard";
$lang["Pages"] = "Pages";
$lang["Categories"] = "Categories";
$lang["Design"] = "Design";
$lang["Media"] = "Media";
$lang["Users"] = "Users";
$lang["Preferences"] = "Preferences";
$lang["Builds"] = "Builds";
$lang["Invalid application request."] = "Invalid application request.";
$lang["Application could not be updated."] = "Application could not be updated.";

$lang["Overview"] = "Overview";
$lang["System & Updates"] = "System & Updates";

$lang["Order List"] = "Order List";
$lang["Reservation List"] = "Reservation List";

# Portable application packages (0.4.9)
$lang["Application ZIP"] = "Application ZIP";
$lang["Install Application"] = "Install Application";
$lang["Application"] = "Application";
$lang["Library"] = "Library";
$lang["Application installed. Enable it when ready."] = "Application installed. Enable it when ready.";
$lang["Application upload failed. Check the server upload limit."] = "Application upload failed. Check the server upload limit.";
$lang["Invalid application manifest."] = "Invalid application manifest.";
$lang["An application with this ID is already installed."] = "An application with this ID is already installed.";
$lang["All"] = "All";
$lang["Libraries"] = "Libraries";
$lang["Core library"] = "Core library";
$lang["Filter applications"] = "Filter applications";
$lang["Bundled"] = "Bundled";

# Shared table property filters
$lang["Field"] = "Field";
$lang["Condition"] = "Condition";
$lang["Add filter"] = "Add filter";
$lang["Clear filters"] = "Clear filters";
$lang["Remove filter"] = "Remove filter";
$lang["Choose a value"] = "Choose a value";
$lang["equals"] = "equals";
$lang["does not equal"] = "does not equal";
$lang["contains"] = "contains";
$lang["starts with"] = "starts with";
$lang["greater than / after"] = "greater than / after";
$lang["at least / on or after"] = "at least / on or after";
$lang["less than / before"] = "less than / before";
$lang["at most / on or before"] = "at most / on or before";
$lang["is empty"] = "is empty";
$lang["is not empty"] = "is not empty";
$lang["External Link"] = "External Link";
$lang["Available"] = "Available";
$lang["File Extension"] = "File Extension";
$lang["Type"] = "Type";
$lang["Apply filter"] = "Apply filter";

# Notifications and translation management
$lang["Notifications"] = "Notifications";
$lang["Notification history"] = "Notification history";
$lang["Your notifications are saved here."] = "Your notifications are saved here.";
$lang["Mark all as read"] = "Mark all as read";
$lang["Mark as read"] = "Mark as read";
$lang["Read"] = "Read";
$lang["Unread"] = "Unread";
$lang["Open source page"] = "Open source page";
$lang["No notifications yet."] = "No notifications yet.";
$lang["success"] = "success";
$lang["error"] = "error";
$lang["warning"] = "warning";
$lang["info"] = "info";
$lang["Translations"] = "Translations";
$lang["PHP defaults are preserved. Your changes override them."] = "PHP defaults are preserved. Your changes override them.";
$lang["Add translation"] = "Add translation";
$lang["Restore language defaults"] = "Restore language defaults";
$lang["Translation key"] = "Translation key";
$lang["Default value"] = "Default value";
$lang["Current value"] = "Current value";
$lang["Custom translation"] = "Custom translation";
$lang["Overridden"] = "Overridden";
$lang["Edit translation"] = "Edit translation";
$lang["Restore default"] = "Restore default";
$lang["Restore defaults"] = "Restore defaults";
$lang["This removes overrides and custom keys for this language. PHP defaults stay unchanged."] = "This removes overrides and custom keys for this language. PHP defaults stay unchanged.";
$lang["Use this key in templates with the zThis tag."] = "Use this key in templates with the zThis tag.";
$lang["Translation saved."] = "Translation saved.";
$lang["Language"] = "Language";
$lang["Default"] = "Default";
$lang["An application runs its own PHP code with the full rights of your site: it can read and change every page, user and order. Its code is not signed or checked. Install only applications whose author you trust."] = "An application runs its own PHP code with the full rights of your site: it can read and change every page, user and order. Its code is not signed or checked. Install only applications whose author you trust.";
$lang["I trust the author of this application"] = "I trust the author of this application";
$lang["Confirm that you trust the author of this application before installing it."] = "Confirm that you trust the author of this application before installing it.";
$lang["Add New Product"] = "Add New Product";
$lang["Traffic"] = "Traffic";
$lang["Page Views"] = "Page Views";
$lang["Unique Visitors"] = "Unique Visitors";
$lang["Daily Average Views"] = "Daily Average Views";
$lang["Views per Visitor"] = "Views per Visitor";
$lang["Most Viewed Page"] = "Most Viewed Page";
$lang["views"] = "views";
$lang["Users and Content"] = "Users and Content";
$lang["New Users"] = "New Users";
$lang["New Pages"] = "New Pages";
$lang["Published Pages"] = "Published Pages";
$lang["in total"] = "in total";
$lang["Sales"] = "Sales";
$lang["Revenue"] = "Revenue";
$lang["Average Order Value"] = "Average Order Value";
$lang["Payments Received"] = "Payments Received";
$lang["Customers"] = "Customers";
$lang["Conversion Rate"] = "Conversion Rate";
$lang["orders per unique visitor"] = "orders per unique visitor";
$lang["New Products"] = "New Products";
$lang["Total Products"] = "Total Products";
$lang["Today"] = "Today";
$lang["Yesterday"] = "Yesterday";
$lang["Last 7 days"] = "Last 7 days";
$lang["Last 30 days"] = "Last 30 days";
$lang["Last 90 days"] = "Last 90 days";
$lang["This month"] = "This month";
$lang["Last month"] = "Last month";
$lang["This year"] = "This year";
$lang["All time"] = "All time";
$lang["Date Range"] = "Date Range";
$lang["Apply"] = "Apply";
$lang["From"] = "From";
$lang["To"] = "To";
$lang["days"] = "days";
$lang["Previous period"] = "Previous period";
$lang["vs previous period"] = "vs previous period";
$lang["Views and Visitors"] = "Views and Visitors";
$lang["Visitors"] = "Visitors";
$lang["Views by Weekday"] = "Views by Weekday";
$lang["Orders and Revenue"] = "Orders and Revenue";
$lang["Order Statuses"] = "Order Statuses";
$lang["Payment Methods"] = "Payment Methods";
$lang["Top Pages"] = "Top Pages";
$lang["Best-selling Products"] = "Best-selling Products";
$lang["Top Customers"] = "Top Customers";
$lang["Latest Users"] = "Latest Users";
$lang["No data for this period."] = "No data for this period.";
$lang["Columns"] = "Columns";
$lang["Default columns"] = "Default columns";
$lang["Created"] = "Created";
$lang["Security warning"] = "Security warning";
$lang["The files of the applications (_apps) can be opened from the web. The web server does not read .htaccess: add the nginx rules from the README (nginx and Plesk)."] = "The files of the applications (_apps) can be opened from the web. The web server does not read .htaccess: add the nginx rules from the README (nginx and Plesk).";
