SCSSPHP Integration Setup Guide

Follow the steps below to properly set up SCSSPHP in the WordPress template:

Step 1: Copy SCSSPHP Folder

Locate the scssphp folder provided in the package.

Copy the entire scssphp folder.

Paste it inside your active WordPress theme (template) directory.

Example path:

wp-content/themes/your-theme/scssphp

Step 2: Add Code to functions.php

Open the provided function.php file from the package.

Copy all the code from that file.

Paste the same code into your theme’s WordPress functions.php file.

Also create a folder of scss and create style.scss file, and _variables.scss

put this code into the style.scss file : **@import "variables";**

Path:

wp-content/themes/your-theme/functions.php
