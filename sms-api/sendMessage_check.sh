if ps aux | grep -v 'grep' | grep 'sendMessage.php' ;
then
  echo "php is not stop"
else
  /usr/bin/php /home/bill80362/sms-api/api/ctl/sendMessage.php &
fi