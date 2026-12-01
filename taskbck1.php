<html>
    <body>
        <form action="task1.php" method="POST">
        Name:<input type="text" name="name"><br>
        Email:<input type="text" name="email"><br>
        Course:<select name="course">
        <option value="PHP">PHP</option>
        <option value="HTML">HTML</option>
        <option value="CSS">CSS</option>
        <option value="JAVASCRIPT">JAVASCRIPT</option><br>
        </select><br>
        Rating:
        <input type="radio" name="Rating" value="1">1
         <input type="radio" name="Rating" value="2">2
          <input type="radio" name="Rating" value="3">3
           <input type="radio" name="Rating" value="4">4
            <input type="radio" name="Rating" value="5">5<br>
            Comments:<br>
            <textarea name="comments"></textarea>
            <input type="checkbox" name="terms">I agree to the terms<br>
            <input type="submit" value="submit feedback">
        </form>
        </body>
</html>