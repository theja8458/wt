<!DOCTYPE html>
<!-- Lab Program 6: File Handling Operations in PHP -->
<html>
<head>
    <title>Reads data from one file and write into another file in PHP</title>
</head>
<body>
<?php
    // Define the file name
    $filename = "my_file.txt";

    // 1. Writing to a file
    // Open the file in write mode ("w"). If the file doesn't exist, it will be created.
    // If it exists, its content will be truncated (emptied).
    $file_handle_write = fopen($filename, "w");

    // Check if the file was opened successfully for writing
    if ($file_handle_write) {
        $content_to_write = "Hello, this is a test line.\n";
        $content_to_write .= "This is the second line.";

        // Write the content to the file
        fwrite($file_handle_write, $content_to_write);

        // Close the file handle
        fclose($file_handle_write);
        echo "Content successfully written to '$filename'.\n";
    } else {
        echo "Error: Unable to open '$filename' for writing.\n";
    }

    // 2. Reading from a file
    // Open the file in read mode ("r")
    $file_handle_read = fopen($filename, "r");

    // Check if the file was opened successfully for reading
    if ($file_handle_read) {
        // Read the entire content of the file
        $read_content = fread($file_handle_read, filesize($filename));

        // Close the file handle
        fclose($file_handle_read);

        echo "\nContent read from '$filename':\n";
        echo $read_content;
    } else {
        echo "Error: Unable to open '$filename' for reading.\n";
    }

    // 3. Copy contents from my_file.txt to file2.txt
    $fname = "my_file.txt";
    // Open file for reading
    $fptr = fopen($fname, "r");
    // Read content of the file
    $content = fread($fptr, filesize($fname));
    // Open for writing
    $fptw = fopen("file2.txt", "w");
    // Write content into another file
    fwrite($fptw, $content);
    echo "<strong>The content copied in file2 is:</strong> <br>" . $content;
    // Close files
    fclose($fptr);
    fclose($fptw);
?>
</body>
</html>

