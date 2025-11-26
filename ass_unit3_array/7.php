 <!-- Create two one dimension array and perform addition of them. -->
<!DOCTYPE html>
<html>
    <head>
        <title>Add two arrays</title>
    </head>
    <body>
        <p id="result"></p>
        <script>
            const arr1= [10, 20, 30, 40, 50];
            const arr2= [5, 15, 25, 35, 45];
            if (arr1.length !== arr2.length) {
                document.getElementById("result").innerHTML= "Array msut have the same length";

            }else {
                const sumArray =[];
                for (let i=0; i< arr1.length; i++) {
                    sumArray.push(arr1[i] + arr2[i]);
                }
                //display
                document.getElementById("result").innerHTML = `
                <b> Array 1: </b> [${arr1.join(", ")}]<br>
                <b>array 2: </b> [${arr2.join(", ")}]<br>
                <b>sum:</b> [${summArray.join(", ")}]
                `;
            }
            </script>
            </body>
            </html>