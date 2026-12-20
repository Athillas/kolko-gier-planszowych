<?php

declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kółko Gier Płanszowych | Strona Głowna</title>
    <link rel="stylesheet" href="styles.css" />
</head>

<body>
    <header>
        <a href="/" id="logo">
            <img src="assets/logo-top2.jpg" />
            <h1>Kółko Gier Płanszowych</h1>
        </a><br>
        <nav>
            <ul>
                <li><a href="#schedule">Rozkład Gier</a></li>/
                <li><a href="#about-us">O Nas</a></li>/
                <li><a href="#contact">Kontakt</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section id="schedule">
            <h2>Rozkład Gier</h2>
            <style>
                ul.day-games li {
                    width: 350px;
                }
                ul.reserved-games
                {
                    margin-left: 1rem;
                }
            </style>
            <?php

            $lista_gier = ["Poniedziałek" => [
                [
                    "time_start" => mktime(16, 30, 0, 12, 21, 2026),
                    "time_end" => mktime(18, 00, 0, 12, 21, 2026),
                    "reserved_games" => [["name" => "Sabotażysta", "number" => 1], ["name" => "UNO", "number" => 1]],
                    "location" => "Biblioteka we Rdzewiaku",
                    "expected_player_count" => 5,
                    "description" => "Zebranie kółka dla nowych członków.",
                    "organized_by" => "Janek"
                ],
                [
                    "time_start" => mktime(17, 00, 0, 12, 21, 2026),
                    "time_end" => mktime(18, 30, 0, 12, 21, 2026),
                    "reserved_games" => [["name" => "Szachy", "number" => 4]],
                    "location" => "Biblioteka we Rdzewiaku",
                    "expected_player_count" => 8,
                    "description" => "Zebranie grupy szachowej.",
                    "organized_by" => "Kuba"
                ],
                [
                    "time_start" => mktime(17, 00, 0, 12, 21, 2026),
                    "time_end" => mktime(18, 30, 0, 12, 21, 2026),
                    "reserved_games" => [["name" => "Szachy", "number" => 4]],
                    "location" => "Biblioteka we Rdzewiaku",
                    "expected_player_count" => 8,
                    "description" => "Zebranie grupy szachowej.",
                    "organized_by" => "Kuba"
                ]
            ], "Wtorek" => [], "Środa" => [], "Czwartek" => [], "Piątek" => [], "Sobota" => [], "Niedziela" => []];

            foreach ($lista_gier as $day => $meetings) {
                if (count($meetings) == 0) continue;

                echo "<article>";
                echo "<h3>", $day, "</h3><br>";
                echo "<ul class='day-games'>";

                foreach ($meetings as $meeting) {
                    echo "<li>";

                    echo "<h4>", date("H:i", $meeting["time_start"]), "-", date("H:i", $meeting["time_end"]), " | ", $meeting["location"], "</h4>";
                    echo "Prowadzona przez: <b>", $meeting["organized_by"], ".</b><br>";

                    if (count($meeting["reserved_games"]) != 0) {
                        echo "Gry zareserwowane: <ul class='reserved-games'>";
                        foreach ($meeting["reserved_games"] as $idx => $game) {
                            echo "<li>", $game["number"], "x ", $game["name"], "";
                            if ($idx + 1 != count($meeting["reserved_games"])) {
                                echo ",</li>";
                                continue;
                            } else {
                                echo ".</li>";
                            }
                            }
                            echo "</li></ul>";
                    } else {
                        echo "Gry zareserwowane: <b>Brak informacji.</b><br>";
                    }
                    echo "Oczekiwana liczba osób: <b>", $meeting["expected_player_count"], ".</b><br>";
                    echo "Opis: <b>", $meeting["description"], "</b><br>";

                    echo "</li>";
                }

                echo "</ul></article>";
            }
            ?>
            </ul>
        </section>
        <section id="about-us">
            <h2>O nas</h2>
            <div>
                <p>
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                    Vestibulum ut laoreet est. Curabitur accumsan est ac maximus lacinia.
                    Curabitur hendrerit volutpat lectus at commodo. Nullam sollicitudin eleifend mauris,
                    nec tristique mi facilisis et. Sed vestibulum quis odio in facilisis.
                    Vivamus pharetra elit nibh, in finibus ligula tempus non.
                </p>
            </div>
        </section>
        <section id="contact">
            <h2>Kontakt</h2>
            Telefon: <b><a href="callto:+48XXXXXXXXX">XXX XXX XXX</a></b> <br>
            E-mail: <b><a href="mailto:kolko.gier.planszowych@gmail.com">kolko.gier.planszowych@gmail.com</a></b>
        </section>
    </main>

    <footer>
        @ 2026 Kółko gier płanszowych<br>
        <a id="logo" style="margin-top: .5rem">
            <img height="50px" src="assets/footer.jpg" />
        </a>
    </footer>
</body>

</html>