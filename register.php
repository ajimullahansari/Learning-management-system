# Prevent directory listing

Options -Indexes

# Protect sensitive configuration files

<FilesMatch "^\.">
Order allow,deny
Deny from all
</FilesMatch>
