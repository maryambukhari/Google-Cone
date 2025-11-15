<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Search Engine</title>
    <!-- Google CSE Script -->
    <script async src="https://cse.google.com/cse.js?cx=950ed056db2c0435c"></script>
    <style>
        /* Body Styling */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f2f2f2;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Header */
        header {
            width: 100%;
            background-color: #4285f4;
            padding: 20px 0;
            text-align: center;
            color: white;
            font-size: 2rem;
            font-weight: bold;
        }

        /* Search Box Container */
        .gcse-search {
            width: 60%;
            margin: 40px auto;
            min-width: 300px;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .gcse-search {
                width: 90%;
            }
        }

        /* Optional: Style Google search results */
        .gsc-results-wrapper-visible {
            box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
            padding: 10px;
            background: white;
        }

    </style>
</head>
<body>
    <header>My Google-like Search</header>

    <!-- Google Search Box -->
    <div class="gcse-search"></div>

    <script>
        // Optional JS for any additional interactivity
        console.log("Custom Google Search Engine loaded!");
    </script>
</body>
</html>
