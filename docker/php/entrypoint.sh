#!/bin/sh
set -e

# 确保存储目录权限正确
if [ -d "/var/www/html/storage" ]; then
    chown -R www-data:www-data /var/www/html/storage
    chmod -R 775 /var/www/html/storage
fi

echo ""
echo "=============================================="
echo "  TFS - 培训机构财务管理系统"
echo "=============================================="
echo ""
echo "  [✓] PHP-FPM 服务启动中..."
echo "  [✓] 环境: ${APP_ENV:-development}"
echo "  [✓] 数据库: ${DB_HOST:-mysql}:${DB_PORT:-3306}"
echo ""
echo "  Startup Success!"
echo ""
echo "=============================================="
echo ""

# 执行传入的命令
exec "$@"
