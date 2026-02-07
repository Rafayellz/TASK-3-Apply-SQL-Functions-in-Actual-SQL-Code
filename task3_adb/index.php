<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SQL Functions Demonstration</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f8f9fa;
            padding: 0;
            min-height: 100vh;
            position: relative;
            display: flex;
            flex-direction: column;
            color: #2c3e50;
            line-height: 1.6;
        }

        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e9ecef;
            padding: 16px 32px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-content {
            max-width: 1400px;
            margin: 0 auto;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1a1a2e;
            letter-spacing: -0.5px;
        }

        .logo::before {
            content: '🗂️';
            margin-right: 8px;
            font-size: 1.2rem;
        }

        .main-content {
            flex: 1;
            padding: 48px 32px;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

        .container {
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 40px;
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            color: #1565c0;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 32px;
            border: 1px solid #90caf9;
        }

        .status-badge::before {
            content: '●';
            color: #4caf50;
            font-size: 0.75rem;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        h1 {
            color: #1a1a2e;
            margin-bottom: 40px;
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .table-wrapper {
            overflow-x: auto;
            margin: 0 -40px;
            padding: 0 40px;
            -webkit-overflow-scrolling: touch;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0 auto;
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            min-width: 800px;
        }

        thead {
            background-color: #1a1a2e;
            color: #ffffff;
        }

        th {
            padding: 18px 20px;
            text-align: left;
            font-weight: 600;
            font-size: 1em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.85em;
        }

        th:first-child {
            border-top-left-radius: 12px;
        }

        th:last-child {
            border-top-right-radius: 12px;
        }

        td {
            padding: 20px;
            border-bottom: 1px solid #e8e8e8;
            transition: all 0.3s ease;
        }

        tbody tr {
            transition: all 0.3s ease;
        }

        tbody tr:nth-child(even) {
            background-color: #fafafa;
        }

        tbody tr:nth-child(odd) {
            background-color: white;
        }

        tbody tr:hover {
            background-color: #f0f4ff;
            transform: scale(1.01);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
        }

        tbody tr:last-child td:first-child {
            border-bottom-left-radius: 12px;
        }

        tbody tr:last-child td:last-child {
            border-bottom-right-radius: 12px;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .function-name {
            font-weight: 700;
            color: #1565c0;
            font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
            font-size: 1rem;
            display: inline-block;
            padding: 6px 14px;
            margin: 35px;
            background-color: #e3f2fd;
            border-radius: 6px;
            border-left: 3px solid #1565c0;
        }

        .example-code {
            font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
            background-color: #f8f9fa;
            padding: 10px 14px;
            border-radius: 6px;
            color: #c7254e;
            font-size: 0.875rem;
            display: inline-block;
            border: 1px solid #e9ecef;
            white-space: nowrap;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #1565c0;
            color: #ffffff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
            font-size: 0.875rem;
            box-shadow: 0 2px 4px rgba(21, 101, 192, 0.2);
        }

        .btn:hover {
            background-color: #0d47a1;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(21, 101, 192, 0.3);
        }

        .btn:active {
            transform: translateY(0);
        }

        .description {
            color: #495057;
            line-height: 1.7;
            font-size: 0.9375rem;
        }

        footer {
            background-color: #ffffff;
            border-top: 1px solid #e9ecef;
            padding: 32px;
            margin-top: 48px;
            text-align: center;
            color: #6c757d;
            font-size: 0.875rem;
        }

        footer p {
            margin: 4px 0;
        }

        footer p:first-child {
            font-weight: 600;
            color: #495057;
        }

        @media (max-width: 1024px) {
            .main-content {
                padding: 32px 24px;
            }

            .container {
                padding: 32px 24px;
            }

            .table-wrapper {
                margin: 0 -24px;
                padding: 0 24px;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 12px 20px;
            }

            .logo {
                font-size: 1.25rem;
            }

            .main-content {
                padding: 24px 16px;
            }

            .container {
                padding: 24px 16px;
                border-radius: 8px;
            }

            h1 {
                font-size: 1.5rem;
                margin-bottom: 24px;
            }

            .status-badge {
                font-size: 0.8125rem;
                padding: 6px 16px;
                margin-bottom: 24px;
            }

            .table-wrapper {
                margin: 0 -16px;
                padding: 0 16px;
            }

            th {
                padding: 14px 16px;
                font-size: 0.75rem;
            }

            td {
                padding: 16px;
            }

            .function-name {
                font-size: 0.875rem;
                padding: 5px 12px;
            }

            .example-code {
                font-size: 0.8125rem;
                padding: 8px 12px;
            }

            .btn {
                padding: 8px 16px;
                font-size: 0.8125rem;
            }

            .description {
                font-size: 0.875rem;
            }

            footer {
                padding: 24px 16px;
                font-size: 0.8125rem;
            }
        }

        @media (max-width: 480px) {
            .navbar {
                padding: 10px 16px;
            }

            .logo {
                font-size: 1.125rem;
            }

            h1 {
                font-size: 1.25rem;
            }

            th {
                padding: 12px 12px;
            }

            td {
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-content">
            <div class="logo">IT223 TASK 3</div>
        </div>
    </nav>

    <main class="main-content">
        <div class="container">
            <h1>SQL Functions Demonstration</h1>
            
            <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>SQL Function</th>
                        <th>Description</th>
                        <th>Example Code</th>
                        <th>Example Output</th>
                    </tr>
                </thead>
                <tbody>
                     <tr>
                        <td colspan="4" style=" color:#0d47a1; text-align:center; font-weight:bold; padding:12px; border-radius:0;">
                            STRING FUNCTIONS
                        </td>

                    <tr>
                        <td class="function-name">ASCII()</td>
                        <td class="description">Returns the ASCII value for the first character</td>
                        <td><code class="example-code">SELECT ASCII(name) FROM employees</code></td>
                        <td><a href="string_output.php?func=ASCII" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">CHARACTER_LENGTH()</td>
                        <td class="description">Returns the length of a string (in characters)</td>
                        <td><code class="example-code">SELECT CHARACTER_LENGTH(name) FROM employees</code></td>
                        <td><a href="string_output.php?func=CHARACTER_LENGTH" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">CONCAT()</td>
                        <td class="description">Adds two or more expressions together</td>
                        <td><code class="example-code">SELECT CONCAT(name,' - Employee') FROM employees</code></td>
                        <td><a href="string_output.php?func=CONCAT" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">CONCAT_WS()</td>
                        <td class="description">Adds two or more expressions together with a separator</td>
                        <td><code class="example-code">SELECT CONCAT_WS('-', name, department) FROM employees</code></td>
                        <td><a href="string_output.php?func=CONCAT_WS" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">FIELD()</td>
                        <td class="description">Returns the index position of a value in a list of values</td>
                        <td><code class="example-code">SELECT FIELD(department,'HR','IT','Finance') FROM employees</code></td>
                        <td><a href="string_output.php?func=FIELD" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">FIND_IN_SET()</td>
                        <td class="description">Returns the position of a string within a list of strings</td>
                        <td><code class="example-code">SELECT FIND_IN_SET(department,'HR,IT,Finance') FROM employees</code></td>
                        <td><a href="string_output.php?func=FIND_IN_SET" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">FORMAT()</td>
                        <td class="description">Formats a number like "#,###.##"</td>
                        <td><code class="example-code">SELECT FORMAT(salary,2) FROM employees</code></td>
                        <td><a href="string_output.php?func=FORMAT" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">INSERT()</td>
                        <td class="description">Inserts a string within a string</td>
                        <td><code class="example-code">SELECT INSERT(name,1,2,'XX') FROM employees</code></td>
                        <td><a href="string_output.php?func=INSERT" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">INSTR()</td>
                        <td class="description">Returns the position of first occurrence of a string</td>
                        <td><code class="example-code">SELECT INSTR(name,'a') FROM employees</code></td>
                        <td><a href="string_output.php?func=INSTR" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">LCASE()</td>
                        <td class="description">Converts a string to lower-case</td>
                        <td><code class="example-code">SELECT LCASE(name) FROM employees</code></td>
                        <td><a href="string_output.php?func=LCASE" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">LEFT()</td>
                        <td class="description">Extracts characters from the left</td>
                        <td><code class="example-code">SELECT LEFT(name,3) FROM employees</code></td>
                        <td><a href="string_output.php?func=LEFT" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">LENGTH()</td>
                        <td class="description">Returns the length of a string (in bytes)</td>
                        <td><code class="example-code">SELECT LENGTH(name) FROM employees</code></td>
                        <td><a href="string_output.php?func=LENGTH" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">LOCATE()</td>
                        <td class="description">Returns the position of first occurrence of a substring</td>
                        <td><code class="example-code">SELECT LOCATE('a',name) FROM employees</code></td>
                        <td><a href="string_output.php?func=LOCATE" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">LOWER()</td>
                        <td class="description">Converts a string to lower-case</td>
                        <td><code class="example-code">SELECT LOWER(name) FROM employees</code></td>
                        <td><a href="string_output.php?func=LOWER" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">LPAD()</td>
                        <td class="description">Left-pads a string with another string</td>
                        <td><code class="example-code">SELECT LPAD(name,20,'*') FROM employees</code></td>
                        <td><a href="string_output.php?func=LPAD" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">LTRIM()</td>
                        <td class="description">Removes leading spaces from a string</td>
                        <td><code class="example-code">SELECT LTRIM(name) FROM employees</code></td>
                        <td><a href="string_output.php?func=LTRIM" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">MID()</td>
                        <td class="description">Extracts a substring from a string</td>
                        <td><code class="example-code">SELECT MID(name,2,4) FROM employees</code></td>
                        <td><a href="string_output.php?func=MID" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">POSITION()</td>
                        <td class="description">Returns the position of first occurrence of a substring</td>
                        <td><code class="example-code">SELECT POSITION('a' IN name) FROM employees</code></td>
                        <td><a href="string_output.php?func=POSITION" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">REPEAT()</td>
                        <td class="description">Repeats a string as many times as specified</td>
                        <td><code class="example-code">SELECT REPEAT(LEFT(name,1),3) FROM employees</code></td>
                        <td><a href="string_output.php?func=REPEAT" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">REPLACE()</td>
                        <td class="description">Replaces all occurrences of a substring</td>
                        <td><code class="example-code">SELECT REPLACE(name,'a','@') FROM employees</code></td>
                        <td><a href="string_output.php?func=REPLACE" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">REVERSE()</td>
                        <td class="description">Reverses a string</td>
                        <td><code class="example-code">SELECT REVERSE(name) FROM employees</code></td>
                        <td><a href="string_output.php?func=REVERSE" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">RIGHT()</td>
                        <td class="description">Extracts characters from the right</td>
                        <td><code class="example-code">SELECT RIGHT(name,3) FROM employees</code></td>
                        <td><a href="string_output.php?func=RIGHT" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">RPAD()</td>
                        <td class="description">Right-pads a string with another string</td>
                        <td><code class="example-code">SELECT RPAD(name,20,'*') FROM employees</code></td>
                        <td><a href="string_output.php?func=RPAD" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">RTRIM()</td>
                        <td class="description">Removes trailing spaces from a string</td>
                        <td><code class="example-code">SELECT RTRIM(name) FROM employees</code></td>
                        <td><a href="string_output.php?func=RTRIM" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">SPACE()</td>
                        <td class="description">Returns a string with a specified number of spaces</td>
                        <td><code class="example-code">SELECT SPACE(5)</code></td>
                        <td><a href="string_output.php?func=SPACE" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">STRCMP()</td>
                        <td class="description">Compares two strings</td>
                        <td><code class="example-code">SELECT STRCMP(name,'Juan Dela Cruz')</code></td>
                        <td><a href="string_output.php?func=STRCMP" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">SUBSTR()</td>
                        <td class="description">Extracts substring from a string</td>
                        <td><code class="example-code">SELECT SUBSTR(name,2,4) FROM employees</code></td>
                        <td><a href="string_output.php?func=SUBSTR" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">SUBSTRING()</td>
                        <td class="description">Extracts substring from a string</td>
                        <td><code class="example-code">SELECT SUBSTRING(name,2,4) FROM employees</code></td>
                        <td><a href="string_output.php?func=SUBSTRING" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">SUBSTRING_INDEX()</td>
                        <td class="description">Returns substring before a specified delimiter</td>
                        <td><code class="example-code">SELECT SUBSTRING_INDEX(email,'@',1) FROM employees</code></td>
                        <td><a href="string_output.php?func=SUBSTRING_INDEX" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">TRIM()</td>
                        <td class="description">Removes leading and trailing spaces</td>
                        <td><code class="example-code">SELECT TRIM(name) FROM employees</code></td>
                        <td><a href="string_output.php?func=TRIM" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">UCASE()</td>
                        <td class="description">Converts a string to upper-case</td>
                        <td><code class="example-code">SELECT UCASE(name) FROM employees</code></td>
                        <td><a href="string_output.php?func=UCASE" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <tr>
                        <td class="function-name">UPPER()</td>
                        <td class="description">Converts a string to upper-case</td>
                        <td><code class="example-code">SELECT UPPER(name) FROM employees</code></td>
                        <td><a href="string_output.php?func=UPPER" class="btn"><span>View Output</span></a></td>
                    </tr>

                    <!-- Numeric -->
                    <tr>
                        <td colspan="4" style=" color:#0d47a1; text-align:center; font-weight:bold; padding:12px; border-radius:0;">
                            NUMERIC FUNCTIONS
                        </td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">ABS()</td>
                        <td class="description" style="text-align:center;">Returns the absolute value of a number</td>
                        <td style="text-align:center;"><code class="example-code">SELECT ABS(-10);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=ABS" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">ACOS()</td>
                        <td class="description" style="text-align:center;">Returns the arc cosine of a number</td>
                        <td style="text-align:center;"><code class="example-code">SELECT ACOS(0.5);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=ACOS" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">ASIN()</td>
                        <td class="description" style="text-align:center;">Returns the arc sine of a number</td>
                        <td style="text-align:center;"><code class="example-code">SELECT ASIN(0.5);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=ASIN" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">ATAN()</td>
                        <td class="description" style="text-align:center;">Returns the arc tangent of one or two numbers</td>
                        <td style="text-align:center;"><code class="example-code">SELECT ATAN(1);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=ATAN" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">ATAN2()</td>
                        <td class="description" style="text-align:center;">Returns the arc tangent of two numbers</td>
                        <td style="text-align:center;"><code class="example-code">SELECT ATAN2(1,1);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=ATAN2" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">AVG()</td>
                        <td class="description" style="text-align:center;">Returns the average value of an expression</td>
                        <td style="text-align:center;"><code class="example-code">SELECT AVG(salary) FROM employees;</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=AVG" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">CEIL()</td>
                        <td class="description" style="text-align:center;">Returns the smallest integer value >= a number</td>
                        <td style="text-align:center;"><code class="example-code">SELECT CEIL(5.3);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=CEIL" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">CEILING()</td>
                        <td class="description" style="text-align:center;">Returns the smallest integer value >= a number</td>
                        <td style="text-align:center;"><code class="example-code">SELECT CEILING(5.3);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=CEILING" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">COS()</td>
                        <td class="description" style="text-align:center;">Returns the cosine of a number</td>
                        <td style="text-align:center;"><code class="example-code">SELECT COS(0);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=COS" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">COT()</td>
                        <td class="description" style="text-align:center;">Returns the cotangent of a number</td>
                        <td style="text-align:center;"><code class="example-code">SELECT COT(1);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=COT" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">COUNT()</td>
                        <td class="description" style="text-align:center;">Returns the number of records returned by a select query</td>
                        <td style="text-align:center;"><code class="example-code">SELECT COUNT(*) FROM employees;</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=COUNT" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">DEGREES()</td>
                        <td class="description" style="text-align:center;">Converts radians to degrees</td>
                        <td style="text-align:center;"><code class="example-code">SELECT DEGREES(PI());</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=DEGREES" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">DIV()</td>
                        <td class="description" style="text-align:center;">Used for integer division</td>
                        <td style="text-align:center;"><code class="example-code">SELECT 10 DIV 3;</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=DIV" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">EXP()</td>
                        <td class="description" style="text-align:center;">Returns e raised to the power of a number</td>
                        <td style="text-align:center;"><code class="example-code">SELECT EXP(1);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=EXP" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">FLOOR()</td>
                        <td class="description" style="text-align:center;">Returns the largest integer value <= a number</td>
                        <td style="text-align:center;"><code class="example-code">SELECT FLOOR(5.7);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=FLOOR" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">GREATEST()</td>
                        <td class="description" style="text-align:center;">Returns the greatest value of the arguments</td>
                        <td style="text-align:center;"><code class="example-code">SELECT GREATEST(5,10,3);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=GREATEST" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">LEAST()</td>
                        <td class="description" style="text-align:center;">Returns the smallest value of the arguments</td>
                        <td style="text-align:center;"><code class="example-code">SELECT LEAST(5,10,3);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=LEAST" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">LN()</td>
                        <td class="description" style="text-align:center;">Returns the natural logarithm of a number</td>
                        <td style="text-align:center;"><code class="example-code">SELECT LN(10);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=LN" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">LOG()</td>
                        <td class="description" style="text-align:center;">Returns natural logarithm or log to a base</td>
                        <td style="text-align:center;"><code class="example-code">SELECT LOG(10);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=LOG" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">LOG10()</td>
                        <td class="description" style="text-align:center;">Returns base-10 logarithm</td>
                        <td style="text-align:center;"><code class="example-code">SELECT LOG10(100);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=LOG10" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">LOG2()</td>
                        <td class="description" style="text-align:center;">Returns base-2 logarithm</td>
                        <td style="text-align:center;"><code class="example-code">SELECT LOG2(8);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=LOG2" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">MAX()</td>
                        <td class="description" style="text-align:center;">Returns the maximum value in a set</td>
                        <td style="text-align:center;"><code class="example-code">SELECT MAX(salary) FROM employees;</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=MAX" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">MIN()</td>
                        <td class="description" style="text-align:center;">Returns the minimum value in a set</td>
                        <td style="text-align:center;"><code class="example-code">SELECT MIN(salary) FROM employees;</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=MIN" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">MOD()</td>
                        <td class="description" style="text-align:center;">Returns remainder of division</td>
                        <td style="text-align:center;"><code class="example-code">SELECT MOD(10,3);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=MOD" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">PI()</td>
                        <td class="description" style="text-align:center;">Returns the value of PI</td>
                        <td style="text-align:center;"><code class="example-code">SELECT PI();</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=PI" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">POW()</td>
                        <td class="description" style="text-align:center;">Returns number raised to a power</td>
                        <td style="text-align:center;"><code class="example-code">SELECT POW(2,3);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=POW" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">POWER()</td>
                        <td class="description" style="text-align:center;">Returns number raised to a power</td>
                        <td style="text-align:center;"><code class="example-code">SELECT POWER(2,3);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=POWER" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">RADIANS()</td>
                        <td class="description" style="text-align:center;">Converts degree to radians</td>
                        <td style="text-align:center;"><code class="example-code">SELECT RADIANS(180);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=RADIANS" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">RAND()</td>
                        <td class="description" style="text-align:center;">Returns a random number</td>
                        <td style="text-align:center;"><code class="example-code">SELECT RAND();</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=RAND" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">ROUND()</td>
                        <td class="description" style="text-align:center;">Rounds number to specified decimals</td>
                        <td style="text-align:center;"><code class="example-code">SELECT ROUND(5.678,2);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=ROUND" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">SIGN()</td>
                        <td class="description" style="text-align:center;">Returns the sign of a number</td>
                        <td style="text-align:center;"><code class="example-code">SELECT SIGN(-5);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=SIGN" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">SIN()</td>
                        <td class="description" style="text-align:center;">Returns the sine of a number</td>
                        <td style="text-align:center;"><code class="example-code">SELECT SIN(PI()/2);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=SIN" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">SQRT()</td>
                        <td class="description" style="text-align:center;">Returns square root of a number</td>
                        <td style="text-align:center;"><code class="example-code">SELECT SQRT(16);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=SQRT" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">SUM()</td>
                        <td class="description" style="text-align:center;">Calculates sum of a set</td>
                        <td style="text-align:center;"><code class="example-code">SELECT SUM(salary) FROM employees;</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=SUM" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">TAN()</td>
                        <td class="description" style="text-align:center;">Returns tangent of a number</td>
                        <td style="text-align:center;"><code class="example-code">SELECT TAN(PI()/4);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=TAN" class="btn">View Output</a></td>
                    </tr>
                    <tr>
                        <td class="function-name" style="text-align:center;">TRUNCATE()</td>
                        <td class="description" style="text-align:center;">Truncates number to specified decimals</td>
                        <td style="text-align:center;"><code class="example-code">SELECT TRUNCATE(5.6789,2);</code></td>
                        <td style="text-align:center;"><a href="numeric_output.php?func=TRUNCATE" class="btn">View Output</a></td>
                    </tr>

                    <!-- Date  -->
                    <tr>
                        <td colspan="4" style="color:#0d47a1; text-align:center; font-weight:bold; padding:12px; border-radius:0;">
                            DATE FUNCTIONS
                        </td>

                    <tr>
                        <td class="function-name" style="text-align:center;">ADDDATE()</td>
                        <td class="description" style="text-align:center;">Adds a time/date interval to a date and returns the date</td>
                        <td style="text-align:center;"><code class="example-code">SELECT ADDDATE('2026-02-05', INTERVAL 5 DAY);</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=ADDDATE" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">ADDTIME()</td>
                        <td class="description" style="text-align:center;">Adds a time interval to a time/datetime and returns it</td>
                        <td style="text-align:center;"><code class="example-code">SELECT ADDTIME('12:00:00', '01:30:00');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=ADDTIME" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">CURDATE()</td>
                        <td class="description" style="text-align:center;">Returns the current date</td>
                        <td style="text-align:center;"><code class="example-code">SELECT CURDATE();</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=CURDATE" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">CURRENT_DATE()</td>
                        <td class="description" style="text-align:center;">Returns the current date</td>
                        <td style="text-align:center;"><code class="example-code">SELECT CURRENT_DATE();</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=CURRENT_DATE" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">CURRENT_TIME()</td>
                        <td class="description" style="text-align:center;">Returns the current time</td>
                        <td style="text-align:center;"><code class="example-code">SELECT CURRENT_TIME();</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=CURRENT_TIME" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">CURRENT_TIMESTAMP()</td>
                        <td class="description" style="text-align:center;">Returns the current date and time</td>
                        <td style="text-align:center;"><code class="example-code">SELECT CURRENT_TIMESTAMP();</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=CURRENT_TIMESTAMP" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">CURTIME()</td>
                        <td class="description" style="text-align:center;">Returns the current time</td>
                        <td style="text-align:center;"><code class="example-code">SELECT CURTIME();</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=CURTIME" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">DATE()</td>
                        <td class="description" style="text-align:center;">Extracts the date part from a datetime expression</td>
                        <td style="text-align:center;"><code class="example-code">SELECT DATE('2026-02-05 12:30:00');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=DATE" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">DATEDIFF()</td>
                        <td class="description" style="text-align:center;">Returns the number of days between two dates</td>
                        <td style="text-align:center;"><code class="example-code">SELECT DATEDIFF('2026-02-10','2026-02-05');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=DATEDIFF" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">DATE_ADD()</td>
                        <td class="description" style="text-align:center;">Adds a time/date interval to a date and returns it</td>
                        <td style="text-align:center;"><code class="example-code">SELECT DATE_ADD('2026-02-05', INTERVAL 1 MONTH);</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=DATE_ADD" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">DATE_FORMAT()</td>
                        <td class="description" style="text-align:center;">Formats a date</td>
                        <td style="text-align:center;"><code class="example-code">SELECT DATE_FORMAT('2026-02-05','%M %d, %Y');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=DATE_FORMAT" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">DATE_SUB()</td>
                        <td class="description" style="text-align:center;">Subtracts a time/date interval from a date and returns it</td>
                        <td style="text-align:center;"><code class="example-code">SELECT DATE_SUB('2026-02-05', INTERVAL 5 DAY);</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=DATE_SUB" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">DAY()</td>
                        <td class="description" style="text-align:center;">Returns the day of the month for a given date</td>
                        <td style="text-align:center;"><code class="example-code">SELECT DAY('2026-02-05');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=DAY" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">DAYNAME()</td>
                        <td class="description" style="text-align:center;">Returns the weekday name for a given date</td>
                        <td style="text-align:center;"><code class="example-code">SELECT DAYNAME('2026-02-05');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=DAYNAME" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">DAYOFMONTH()</td>
                        <td class="description" style="text-align:center;">Returns the day of the month for a given date</td>
                        <td style="text-align:center;"><code class="example-code">SELECT DAYOFMONTH('2026-02-05');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=DAYOFMONTH" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">DAYOFWEEK()</td>
                        <td class="description" style="text-align:center;">Returns the weekday index for a given date</td>
                        <td style="text-align:center;"><code class="example-code">SELECT DAYOFWEEK('2026-02-05');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=DAYOFWEEK" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">DAYOFYEAR()</td>
                        <td class="description" style="text-align:center;">Returns the day of the year for a given date</td>
                        <td style="text-align:center;"><code class="example-code">SELECT DAYOFYEAR('2026-02-05');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=DAYOFYEAR" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">EXTRACT()</td>
                        <td class="description" style="text-align:center;">Extracts a part from a given date</td>
                        <td style="text-align:center;"><code class="example-code">SELECT EXTRACT(YEAR FROM '2026-02-05');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=EXTRACT" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">FROM_DAYS()</td>
                        <td class="description" style="text-align:center;">Returns a date from a numeric date value</td>
                        <td style="text-align:center;"><code class="example-code">SELECT FROM_DAYS(738485);</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=FROM_DAYS" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">HOUR()</td>
                        <td class="description" style="text-align:center;">Returns the hour part for a given datetime</td>
                        <td style="text-align:center;"><code class="example-code">SELECT HOUR('2026-02-05 14:23:45');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=HOUR" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">LAST_DAY()</td>
                        <td class="description" style="text-align:center;">Extracts the last day of the month for a given date</td>
                        <td style="text-align:center;"><code class="example-code">SELECT LAST_DAY('2026-02-05');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=LAST_DAY" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">LOCALTIME()</td>
                        <td class="description" style="text-align:center;">Returns the current date and time</td>
                        <td style="text-align:center;"><code class="example-code">SELECT LOCALTIME();</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=LOCALTIME" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">LOCALTIMESTAMP()</td>
                        <td class="description" style="text-align:center;">Returns the current date and time</td>
                        <td style="text-align:center;"><code class="example-code">SELECT LOCALTIMESTAMP();</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=LOCALTIMESTAMP" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">MAKEDATE()</td>
                        <td class="description" style="text-align:center;">Creates and returns a date based on a year and a day-of-year value</td>
                        <td style="text-align:center;"><code class="example-code">SELECT MAKEDATE(2026, 36);</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=MAKEDATE" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">MAKETIME()</td>
                        <td class="description" style="text-align:center;">Creates and returns a time based on hour, minute, second</td>
                        <td style="text-align:center;"><code class="example-code">SELECT MAKETIME(12, 30, 45);</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=MAKETIME" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">MICROSECOND()</td>
                        <td class="description" style="text-align:center;">Returns the microsecond part of a time/datetime</td>
                        <td style="text-align:center;"><code class="example-code">SELECT MICROSECOND('12:23:34.123456');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=MICROSECOND" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">MINUTE()</td>
                        <td class="description" style="text-align:center;">Returns the minute part of a time/datetime</td>
                        <td style="text-align:center;"><code class="example-code">SELECT MINUTE('12:23:34');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=MINUTE" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">MONTH()</td>
                        <td class="description" style="text-align:center;">Returns the month part for a given date</td>
                        <td style="text-align:center;"><code class="example-code">SELECT MONTH('2026-02-05');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=MONTH" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">MONTHNAME()</td>
                        <td class="description" style="text-align:center;">Returns the name of the month for a given date</td>
                        <td style="text-align:center;"><code class="example-code">SELECT MONTHNAME('2026-02-05');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=MONTHNAME" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">NOW()</td>
                        <td class="description" style="text-align:center;">Returns the current date and time</td>
                        <td style="text-align:center;"><code class="example-code">SELECT NOW();</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=NOW" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">PERIOD_ADD()</td>
                        <td class="description" style="text-align:center;">Adds a specified number of months to a period</td>
                        <td style="text-align:center;"><code class="example-code">SELECT PERIOD_ADD(202602, 2);</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=PERIOD_ADD" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">PERIOD_DIFF()</td>
                        <td class="description" style="text-align:center;">Returns the difference between two periods</td>
                        <td style="text-align:center;"><code class="example-code">SELECT PERIOD_DIFF(202602,202601);</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=PERIOD_DIFF" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">QUARTER()</td>
                        <td class="description" style="text-align:center;">Returns the quarter of the year for a given date</td>
                        <td style="text-align:center;"><code class="example-code">SELECT QUARTER('2026-02-05');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=QUARTER" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">SECOND()</td>
                        <td class="description" style="text-align:center;">Returns the seconds part of a time/datetime</td>
                        <td style="text-align:center;"><code class="example-code">SELECT SECOND('12:23:34');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=SECOND" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">SEC_TO_TIME()</td>
                        <td class="description" style="text-align:center;">Returns a time value based on the specified seconds</td>
                        <td style="text-align:center;"><code class="example-code">SELECT SEC_TO_TIME(3600);</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=SEC_TO_TIME" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">STR_TO_DATE()</td>
                        <td class="description" style="text-align:center;">Returns a date based on a string and a format</td>
                        <td style="text-align:center;"><code class="example-code">SELECT STR_TO_DATE('05,02,2026','%d,%m,%Y');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=STR_TO_DATE" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">SUBDATE()</td>
                        <td class="description" style="text-align:center;">Subtracts a time/date interval from a date and returns it</td>
                        <td style="text-align:center;"><code class="example-code">SELECT SUBDATE('2026-02-05', INTERVAL 5 DAY);</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=SUBDATE" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">SUBTIME()</td>
                        <td class="description" style="text-align:center;">Subtracts a time interval from a datetime and returns it</td>
                        <td style="text-align:center;"><code class="example-code">SELECT SUBTIME('12:00:00','01:30:00');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=SUBTIME" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">SYSDATE()</td>
                        <td class="description" style="text-align:center;">Returns the current date and time</td>
                        <td style="text-align:center;"><code class="example-code">SELECT SYSDATE();</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=SYSDATE" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">TIME()</td>
                        <td class="description" style="text-align:center;">Extracts the time part from a given time/datetime</td>
                        <td style="text-align:center;"><code class="example-code">SELECT TIME('2026-02-05 12:23:34');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=TIME" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">TIME_FORMAT()</td>
                        <td class="description" style="text-align:center;">Formats a time by a specified format</td>
                        <td style="text-align:center;"><code class="example-code">SELECT TIME_FORMAT('12:23:34','%H:%i');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=TIME_FORMAT" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">TIME_TO_SEC()</td>
                        <td class="description" style="text-align:center;">Converts a time value into seconds</td>
                        <td style="text-align:center;"><code class="example-code">SELECT TIME_TO_SEC('01:00:00');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=TIME_TO_SEC" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">TIMEDIFF()</td>
                        <td class="description" style="text-align:center;">Returns the difference between two time/datetime expressions</td>
                        <td style="text-align:center;"><code class="example-code">SELECT TIMEDIFF('12:23:34','11:00:00');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=TIMEDIFF" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">TIMESTAMP()</td>
                        <td class="description" style="text-align:center;">Returns a datetime value based on a date or datetime value</td>
                        <td style="text-align:center;"><code class="example-code">SELECT TIMESTAMP('2026-02-05','12:23:34');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=TIMESTAMP" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">TO_DAYS()</td>
                        <td class="description" style="text-align:center;">Returns the number of days since date '0000-00-00'</td>
                        <td style="text-align:center;"><code class="example-code">SELECT TO_DAYS('2026-02-05');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=TO_DAYS" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">WEEK()</td>
                        <td class="description" style="text-align:center;">Returns the week number for a given date</td>
                        <td style="text-align:center;"><code class="example-code">SELECT WEEK('2026-02-05');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=WEEK" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">WEEKDAY()</td>
                        <td class="description" style="text-align:center;">Returns the weekday number for a given date</td>
                        <td style="text-align:center;"><code class="example-code">SELECT WEEKDAY('2026-02-05');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=WEEKDAY" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">WEEKOFYEAR()</td>
                        <td class="description" style="text-align:center;">Returns the week number for a given date</td>
                        <td style="text-align:center;"><code class="example-code">SELECT WEEKOFYEAR('2026-02-05');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=WEEKOFYEAR" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">YEAR()</td>
                        <td class="description" style="text-align:center;">Returns the year part for a given date</td>
                        <td style="text-align:center;"><code class="example-code">SELECT YEAR('2026-02-05');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=YEAR" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">YEARWEEK()</td>
                        <td class="description" style="text-align:center;">Returns the year and week number for a given date</td>
                        <td style="text-align:center;"><code class="example-code">SELECT YEARWEEK('2026-02-05');</code></td>
                        <td style="text-align:center;"><a href="datetime_output.php?func=YEARWEEK" class="btn">View Output</a></td>
                    </tr>

                    <!-- Advanced  -->
                    <tr>
                        <td colspan="4" style=" color:#0d47a1; text-align:center; font-weight:bold; padding:12px; border-radius:0;">
                            ADVANCED FUNCTIONS
                        </td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">BIN()</td>
                        <td class="description" style="text-align:center;">Returns a binary representation of a number</td>
                        <td style="text-align:center;"><code class="example-code">SELECT BIN(5);</code></td>
                        <td style="text-align:center;"><a href="advanced_output.php?func=BIN" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">BINARY()</td>
                        <td class="description" style="text-align:center;">Converts a value to a binary string</td>
                        <td style="text-align:center;"><code class="example-code">SELECT BINARY('Hello');</code></td>
                        <td style="text-align:center;"><a href="advanced_output.php?func=BINARY" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">CASE</td>
                        <td class="description" style="text-align:center;">Goes through conditions and returns a value for the first match</td>
                        <td style="text-align:center;"><code class="example-code">SELECT CASE WHEN salary>30000 THEN 'High' ELSE 'Low' END FROM employees;</code></td>
                        <td style="text-align:center;"><a href="advanced_output.php?func=CASE" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">CAST()</td>
                        <td class="description" style="text-align:center;">Converts a value into a specified datatype</td>
                        <td style="text-align:center;"><code class="example-code">SELECT CAST(salary AS CHAR) FROM employees;</code></td>
                        <td style="text-align:center;"><a href="advanced_output.php?func=CAST" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">COALESCE()</td>
                        <td class="description" style="text-align:center;">Returns the first non-null value in a list</td>
                        <td style="text-align:center;"><code class="example-code">SELECT COALESCE(email,'No Email') FROM employees;</code></td>
                        <td style="text-align:center;"><a href="advanced_output.php?func=COALESCE" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">CONNECTION_ID()</td>
                        <td class="description" style="text-align:center;">Returns the unique connection ID for the current session</td>
                        <td style="text-align:center;"><code class="example-code">SELECT CONNECTION_ID();</code></td>
                        <td style="text-align:center;"><a href="advanced_output.php?func=CONNECTION_ID" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">CONV()</td>
                        <td class="description" style="text-align:center;">Converts a number from one numeric base to another</td>
                        <td style="text-align:center;"><code class="example-code">SELECT CONV(10,10,2);</code></td>
                        <td style="text-align:center;"><a href="advanced_output.php?func=CONV" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">CONVERT()</td>
                        <td class="description" style="text-align:center;">Converts a value into the specified datatype or character set</td>
                        <td style="text-align:center;"><code class="example-code">SELECT CONVERT(name USING utf8) FROM employees;</code></td>
                        <td style="text-align:center;"><a href="advanced_output.php?func=CONVERT" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">CURRENT_USER()</td>
                        <td class="description" style="text-align:center;">Returns the MySQL account used for authentication</td>
                        <td style="text-align:center;"><code class="example-code">SELECT CURRENT_USER();</code></td>
                        <td style="text-align:center;"><a href="advanced_output.php?func=CURRENT_USER" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">DATABASE()</td>
                        <td class="description" style="text-align:center;">Returns the name of the current database</td>
                        <td style="text-align:center;"><code class="example-code">SELECT DATABASE();</code></td>
                        <td style="text-align:center;"><a href="advanced_output.php?func=DATABASE" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">IF()</td>
                        <td class="description" style="text-align:center;">Returns a value if condition is TRUE, else another value</td>
                        <td style="text-align:center;"><code class="example-code">SELECT IF(salary>30000,'High','Low') FROM employees;</code></td>
                        <td style="text-align:center;"><a href="advanced_output.php?func=IF" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">IFNULL()</td>
                        <td class="description" style="text-align:center;">Returns a specified value if expression is NULL</td>
                        <td style="text-align:center;"><code class="example-code">SELECT IFNULL(email,'No Email') FROM employees;</code></td>
                        <td style="text-align:center;"><a href="advanced_output.php?func=IFNULL" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">ISNULL()</td>
                        <td class="description" style="text-align:center;">Returns 1 if expression is NULL, 0 otherwise</td>
                        <td style="text-align:center;"><code class="example-code">SELECT ISNULL(email) FROM employees;</code></td>
                        <td style="text-align:center;"><a href="advanced_output.php?func=ISNULL" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">LAST_INSERT_ID()</td>
                        <td class="description" style="text-align:center;">Returns the AUTO_INCREMENT ID of last insert</td>
                        <td style="text-align:center;"><code class="example-code">SELECT LAST_INSERT_ID();</code></td>
                        <td style="text-align:center;"><a href="advanced_output.php?func=LAST_INSERT_ID" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">NULLIF()</td>
                        <td class="description" style="text-align:center;">Returns NULL if two expressions are equal</td>
                        <td style="text-align:center;"><code class="example-code">SELECT NULLIF(salary,28000) FROM employees;</code></td>
                        <td style="text-align:center;"><a href="advanced_output.php?func=NULLIF" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">SESSION_USER()</td>
                        <td class="description" style="text-align:center;">Returns the current MySQL session user</td>
                        <td style="text-align:center;"><code class="example-code">SELECT SESSION_USER();</code></td>
                        <td style="text-align:center;"><a href="advanced_output.php?func=SESSION_USER" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">SYSTEM_USER()</td>
                        <td class="description" style="text-align:center;">Returns the current MySQL system user</td>
                        <td style="text-align:center;"><code class="example-code">SELECT SYSTEM_USER();</code></td>
                        <td style="text-align:center;"><a href="advanced_output.php?func=SYSTEM_USER" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">USER()</td>
                        <td class="description" style="text-align:center;">Returns the current MySQL user</td>
                        <td style="text-align:center;"><code class="example-code">SELECT USER();</code></td>
                        <td style="text-align:center;"><a href="advanced_output.php?func=USER" class="btn">View Output</a></td>
                    </tr>

                    <tr>
                        <td class="function-name" style="text-align:center;">VERSION()</td>
                        <td class="description" style="text-align:center;">Returns the current MySQL version</td>
                        <td style="text-align:center;"><code class="example-code">SELECT VERSION();</code></td>
                        <td style="text-align:center;"><a href="advanced_output.php?func=VERSION" class="btn">View Output</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
        </div>
    </main>

    <footer>
        <p>Task 3 for IT223 Advanced Database Systems</p>
        <p>Apply SQL Functions in Actual SQL Code</p>
    </footer>
</body>
</html>
