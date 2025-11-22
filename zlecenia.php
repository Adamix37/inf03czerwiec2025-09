<?php 
$conn = new mysqli("localhost", "root", "", "Remonty");
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl.css">
    <title>Remonty</title>
</head>
<body>
    <header>
        <h1>Malowanie i gipsowanie</h1>
    </header>
    <main>
            <nav>
                <a href="kontakt.html">Kontakt</a>
                <a href="https://remonty.pl" target="_blank">Partnerzy</a>
            </nav>
            <div id="boczny">
                <img src="tapeta_lewa.png" alt="usługi">
                <img src="tapeta_prawa.png" alt="usługi">
                <img src="tapeta_lewa.png" alt="usługi">
            </div>
            <section id="lewy">
                <h2>Dla klientów</h2>
                <form method="post">
                    <label for="iloscPracownikow">Ilu co najmniej pracowników potrzebujesz?</label><br>
                    <input type="number" id="iloscPracownikow" name="iloscPracownikow"></input>
                    <button type="submit" id="submit" name="submit">Szukaj firm</button><br>
                    <?php
                        if(isset($_POST["submit"])){
                            $iloscPracownikow = $_POST["iloscPracownikow"];
                            $query1 = $conn->query("SELECT nazwa_firmy, liczba_pracownikow FROM wykonawcy WHERE liczba_pracownikow >= ".$iloscPracownikow);
                            while($row = $query1->fetch_row()){
                                echo $row[0].", ".$row[1]." pracowników<br>";
                            }
                        }
                    ?>
                </form>
            </section>
            <section id="srodek">
                <h2>Dla wykonawców</h2>
                <form method="post">
                    <select name="miasto">
                        <?php
                        $query2 = $conn->query("SELECT DISTINCT miasto FROM klienci ORDER BY miasto ASC");
                        while($row = $query2->fetch_row()){
                            echo "<option value='".$row[0]."'>".$row[0]."</option>";
                        }
                        ?>
                    </select><br>
                    <label>malowanie<input type="radio" name="rodzajZadania" value="malowanie" checked></label><br>
                    <label>gipsowanie<input type="radio" name="rodzajZadania" value="gipsowanie"></label><br>
                    <button type="submit" name="szukanieKlientow">Szukaj klientów</button>
                    <?php
                        if(isset($_POST["szukanieKlientow"])){
                            echo "<ul>";
                            $miasto = $_POST["miasto"];
                            $rodzajZadania = $_POST["rodzajZadania"];
                            $query3 = $conn->query('SELECT klienci.imie, zlecenia.cena FROM klienci JOIN zlecenia ON klienci.id_klienta = zlecenia.id_klienta WHERE klienci.miasto = "'.$miasto.'" AND zlecenia.rodzaj = "'.$rodzajZadania.'"');

                            while($row = $query3->fetch_row()){
                                echo "<li>".$row[0]." - ".$row[1]."</li>";
                            }
                            echo "</ul>";
                        }
                    ?>
                </form>
            </section>
    </main>
    <footer>
        <b>Stronę wykonał: 0000</b>
    </footer>
</body>
<?php $conn->close() ?>
</html>