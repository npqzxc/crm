#!/bin/bash
set -e

mkdir -p /var/run/mysqld /var/log/mysql /var/log/supervisor
chown mysql:mysql /var/run/mysqld /var/log/mysql

if [ ! -d /var/lib/mysql/phpcrm ]; then
    echo "Initializing MariaDB..."
    mysqld --user=mysql &
    RETRY=0
    while [ $RETRY -lt 30 ]; do
        if mysqladmin ping --silent 2>/dev/null; then
            echo "MariaDB is ready."
            break
        fi
        sleep 2
        RETRY=$((RETRY+1))
    done

    if ! mysqladmin ping --silent 2>/dev/null; then
        echo "ERROR: MariaDB failed to start"
        exit 1
    fi

    echo "Importing database..."
    mysql -u root < /app/database/init.sql

    echo "Configuring root user..."
    mysql -u root -e "CREATE USER IF NOT EXISTS 'root'@'127.0.0.1' IDENTIFIED BY 'root123'; GRANT ALL PRIVILEGES ON *.* TO 'root'@'127.0.0.1' WITH GRANT OPTION; CREATE USER IF NOT EXISTS 'root'@'%' IDENTIFIED BY 'root123'; GRANT ALL PRIVILEGES ON *.* TO 'root'@'%' WITH GRANT OPTION; FLUSH PRIVILEGES;"

    echo "Stopping temporary MariaDB..."
    mysqladmin -u root shutdown

    echo "MariaDB initialization complete."
fi

exec "$@"
