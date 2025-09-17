#!/bin/bash
input="/var/www/html/oosc-jammukashmir-demo/app/webroot/files/export_excel/shell_command.txt"
while IFS= read -r var
do
output=$(eval "$var")
echo "$output"
done < "$input"
> "$input"
