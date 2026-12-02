import java.io.*;
import javax.servlet.*;
import javax.servlet.http.*;

/**
 * Lab Program 7: Reads user and card details from cookies and confirms book purchase.
 */
public class LoginSuccess extends HttpServlet {
    protected void doGet(HttpServletRequest req, HttpServletResponse res) throws ServletException, IOException {
        Cookie[] mycookie = req.getCookies();
        res.setContentType("text/html");
        PrintWriter out = res.getWriter();

        String book = req.getParameter("book");
        out.print("<h2>welcome " + mycookie[0].getValue() + "</h2><hr>");
        out.print("<h3>Thank you for purchasing book:" + book + "</h3><hr>");
        out.print("<h3>Rs.250 debited from credit card: " + mycookie[1].getValue() + "</h3>");
        out.close();
    }
}

