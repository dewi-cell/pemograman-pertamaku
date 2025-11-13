<html>
<head>
    <title>Form Tugas 1</title>
</head>
<body>
    <h1>From Tugas 1</h1>
    <from method="post" action="check.php">
        <p>
            <label>Alamat Web:</label>
            <input type="text" name="website" placeholder="Masukkan URL Web..."/>
        </p>
        <p>
            <label>Tanggal Lahir:</label>
            <input type="date" name="birthdate"/>
        </p>
            <label for="age">Umur:</label>
            <select id="age" name="age">
                <option value="18">18</option>
                <option value="19">19</option>
                <option value="20">20</option>
                <option value="21">21</option>
                <option value="22">22</option>
                <option value="23">23</option>
                <option value="24">24</option>
            </select>
        </p>
        <p>
            <input type="submit" name="submit" value="send"/>
        </p>
</body>
</html>