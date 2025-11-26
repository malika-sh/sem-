<!DOCTYPE html>
<html>
    <head>
        <title>Sort Associative Array</title>
    </head>
    <body>
        <h2>Semester marks(sorted by semester)</h2>
        <p id="result"></p>
        <script>
            const SEM = {
                1: 43,
                2: 65,
                3: 85,
                4: 25,
                5: 6
            };
            const sortedEntries= object.entries(SEM).sort((a,b) => a[0] - b[0]);

            let output = "<b>semester</b> &nbsp;&nnsp; <b>Marks</b><br>";
            sortedEntries.forEach(([sem, marks]) => {
                output += `${sem} &nbsp;&nbsp;&nbsp;&nbsp; ${marks} <br>`;
            });
            document.getElementById("result").innerHTML = output;
        </script>
    </body>
    </html>