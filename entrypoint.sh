
#!/bin/bash
set -e

mkdir -p /run/mysqld
chown mysql:mysql /run/mysqld

if [ ! -d /var/lib/mysql/mysql ]; then
    mariadb-install-db --user=mysql --datadir=/var/lib/mysql
fi

mariadbd --user=mysql --skip-networking &
DB_PID=$!

until mysqladmin --socket=/run/mysqld/mysqld.sock ping --silent; do
    sleep 1
done

mysql --socket=/run/mysqld/mysqld.sock -u root < /init.sql

mysqladmin --socket=/run/mysqld/mysqld.sock -u root shutdown

wait "$DB_PID" || true

exec /usr/bin/supervisord -n -c /etc/supervisor/conf.d/supervisord.conf