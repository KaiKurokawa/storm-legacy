<?PHP
function file_name_funct($s)
{
  $name_array = ('/r/n');
  $s = (string) $s; // преобразуем в строковое значение
  $s = strip_tags($s); // убираем HTML-теги
  $s = str_replace(array('\r\n', "\"", "\'", "\"", "\n", "\r"), " ", $s); // убираем перевод каретки
  $s = str_replace(" ", "", $s); // заменяем пробелы знаком минус
  return $s; // возвращаем результат
}
