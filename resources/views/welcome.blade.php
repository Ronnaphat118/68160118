<!DOCTYPE HTML>
<html>
    <head>
        <title>Workshop#HTML-FORM</title>
        <link rel="stylesheet" href="css/mycss.css"/>
    <body>
        <style>
            body{
                background-color: lightpink;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                min-height: 0vh;
                margin: 0;
            }
            h1{
                color: purple;
            }
        </style>
        <form action="#" method="get">
        <h1>Workshop #HTML-FORM</h1>
        <table>
            <thead>
                <tr>
                    <td>
                        ชื่อ
                    </td>
                    <td>
                        <input type="Text" name="name" />
                    </td>
                </tr>
                <tr>
                    <td>
                        สกุล
                    </td>
                    <td>
                        <input type="Text" name="lname" />
                    </td>
                </tr>
                <tr>
                    <td>
                        วัน/เดือน/ปีเกิด
                    </td>
                    <td>
                        <input type="Date" name="date" />
                    </td>
                </tr>
                <tr>
                    <td>
                        อายุ
                    </td>
                    <td>
                        <input type="Number" name="age" />
                    </td>
                </tr>
                <tr>
                    <td>
                        เพศ
                    </td>
                    <td>
                        <input type="Radio" name="Gender" id="radio-m" value="m"/>
                        <label for="radio-m">ชาย</label>
                        <input type="Radio" name="Gender" id="radio-f" value="f"/>
                        <label for="radio-f">หญิง</label>
                    </td>
                </tr>
                <tr>
                    <td>
                        รูป
                    </td>
                    <td>
                        <input type="File" name="picture"/>
                    </td>
                </tr>
                <tr>
                    <td>
                        ที่อยู่
                    </td>
                    <td>
                        <form>
                            <textarea rows="4" cols="40"></textarea>
                        </form>
                    </td>
                </tr>
                <tr>
                    <td>
                        สีที่ชอบ
                    </td>
                    <td>
                        <form>
                            <select id="color" name="colors" size="1">
                                <option value="Red">สีแดง</option>
                                <option value="Blue">สีน้ำเงิน</option>
                                <option value="Yellow">สีเหลือง</option>
                                <option value="Yellow">สีเขียว</option>
                            </select>
                        </form>
                    </td>
                </tr>
                <tr>
                    <td>
                    แนวเพลงที่ชอบ
                    </td>
                    <td>
                        <input type="Radio" name="music" id="radio-music1" value="m"/>
                        <label for="music1">เพื่อชีวิต</label>
                        <input type="Radio" name="music" id="radio-music2" value="f"/>
                        <label for="music2">ลูกทุ่ง</label>
                        <input type="Radio" name="music" id="radio-other" value="o"/>
                        <label for="other">อื่นๆ</label>
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type="reset" value="Reset">
                        <input type="submit" value="Submit">
                    </td>
                </tr>
            </table>
        </thead>
    </body>
</html>
