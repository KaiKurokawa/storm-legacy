<?PHP
header('Content-type: text/html; charset=utf-8');
echo "<form action='' method=POST>";
echo "<br><br><br><label><input type='radio' name='radio' value='nmu_yes' onclick='hideFields_nmu_yes(true); hideFields_nmu_no(false)'>
Неблагоприятных метеорологических условий <b>не ожидается</b> </p></label>
<label><input type='radio' name='radio' value='nmu_no' onclick='hideFields_nmu_yes(false);hideFields_nmu_no(true);'> Неблагоприятные метеорологические условия <b>ожидаются</b></p></label>";
echo "<div id='nmu_yes'>
        <p >Должность: <input type=text name='editor_post_gidro' size='30' value='false'/></p></div> 
		
		<div id='nmu_no'> <p>Должность: <input type=text name='editor_post_gidro' size='30' value='5'/></p></div>";

echo "<br><p align='center'><input type='submit' class='btn-style2' name='add_contact' value='Сохранить'></p></form>";


if (!empty($_POST['add_contact'])) {
        echo $_POST['radio'];
}
?>

<script type='text/javascript'>
        document.getElementById('nmu_yes').style.display = 'none';

        function hideFields_nmu_yes(hide) {
                document.getElementById('nmu_yes').style.display = hide ? 'none' : 'block';
        }

        document.getElementById('nmu_no').style.display = 'none';

        function hideFields_nmu_no(hide) {
                document.getElementById('nmu_no').style.display = hide ? 'none' : 'block';
        }
</script>