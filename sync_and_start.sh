#!/bin/bash
# Sync budget-buddy to htdocs and start XAMPP services
rsync -a --delete /home/mugeshraj/Downloads/budget-buddy/frontend /opt/lampp/htdocs/budget-buddy/
rsync -a --delete /home/mugeshraj/Downloads/budget-buddy/backend  /opt/lampp/htdocs/budget-buddy/
rsync -a --delete /home/mugeshraj/Downloads/budget-buddy/database /opt/lampp/htdocs/budget-buddy/
/opt/lampp/lampp startmysql
echo "Done"
