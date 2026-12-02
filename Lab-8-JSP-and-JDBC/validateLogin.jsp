<%@page import="java.sql.*"%>
<%@page import="javax.sql.*"%>
<%@page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8"%>
<!DOCTYPE html>
<!-- Lab Program 8: Validates user login via Oracle JDBC and displays book catalogue -->
<html>
<head>
    <title>Book Catalogue</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
<%
    Connection conn = null;
    PreparedStatement pstmt = null;
    ResultSet rs = null;
    String userid = request.getParameter("userid");
    String password = request.getParameter("password");
    boolean isValidUser = false;

    // Database connection details
    String dbURL = "jdbc:oracle:thin:@localhost:1521:xe"; // Replace with your Oracle SID and port
    String dbUser = "system"; // Replace with your database username
    String dbPassword = "tiger"; // Replace with your database password

    try {
        // Load the Oracle JDBC driver
        Class.forName("oracle.jdbc.driver.OracleDriver");

        // Establish the connection
        conn = DriverManager.getConnection(dbURL, dbUser, dbPassword);

        // Validate user credentials
        String userQuery = "SELECT user_id FROM users WHERE user_id = ? AND password = ?";
        pstmt = conn.prepareStatement(userQuery);
        pstmt.setString(1, userid);
        pstmt.setString(2, password);
        rs = pstmt.executeQuery();

        if (rs.next()) {
            isValidUser = true;
            session.setAttribute("username", userid); // Store user in session
        }

        rs.close();
        pstmt.close();

        if (isValidUser) {
            out.println("<h2>Welcome, " + userid + "! Here is the book catalogue.</h2>");

            // Display the book catalogue
            String bookQuery = "SELECT book_id, title, author, published_year FROM book_catalogue ORDER BY title";
            pstmt = conn.prepareStatement(bookQuery);
            rs = pstmt.executeQuery();

            out.println("<table>");
            out.println("<tr><th>Book ID</th><th>Title</th><th>Author</th><th>Published Year</th></tr>");

            while (rs.next()) {
                out.println("<tr>");
                out.println("<td>" + rs.getInt("book_id") + "</td>");
                out.println("<td>" + rs.getString("title") + "</td>");
                out.println("<td>" + rs.getString("author") + "</td>");
                out.println("<td>" + rs.getInt("published_year") + "</td>");
                out.println("</tr>");
            }
            out.println("</table>");
        } else {
            out.println("<h2>Invalid username or password.</h2>");
            out.println("<a href='Login.html'>Try again</a>");
        }
    } catch (ClassNotFoundException e) {
        out.println("<h3>JDBC Driver not found.</h3>");
        out.println(e.getMessage());
    } catch (SQLException e) {
        out.println("<h3>Database error occurred.</h3>");
        out.println(e.getMessage());
    } finally {
        // Close resources
        try { if (rs != null) rs.close(); } catch (SQLException e) {}
        try { if (pstmt != null) pstmt.close(); } catch (SQLException e) {}
        try { if (conn != null) conn.close(); } catch (SQLException e) {}
    }
%>
</body>
</html>

