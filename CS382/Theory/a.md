 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Account</title>
</head>
<body>
    <!-- <h1> Account information</h1>
     <form onsubmit="form(event)">
        <label>Deposit:</label>
        <input type="text" id="depo" required/>
        <br>
        <label>withdraw:</label>
        <input type="number" id="witdr" required/>
        <br>
       
        
<br>
        <button type="submit"> submit </button>

     </form> -->

     <!-- <script>

// ------- OBJECT LITERAL -------

        const car ={
            make: "kia",
            model: "pegas",
            year: 2026,
            color: "white" ,

            getCarInfo: function(){
                  
                return this.make + " " + this.model + " " + this.year + " " + this.color + " " + this.owner;
            }
           
        };
        car.owner= "khaled";
        console.log(car.getCarInfo());
   
        // console.log("Maker:", car.make);
        // console.log("Model:", car.model);
        // console.log("Year:", car.year);
        // console.log("Color:", car.color);

     </script> -->
<!-- 
 <script>

//-------- OBJECT CONSTRUCTOR --------

Student= function(name,id,marks){

    this.name=name;
    this.id=id;
    this.marks=marks;
  

    this.isPassed = function(){
        if(this.marks>=50 ){
            console.log( this.name + " " + "has passed" );
        } else {
            console.log( this.name + " " + "has failed" );
        }
     

    }
    
};
    const s1= new Student ("khaled", 33,90);
    const s2= new Student ("Remas",44,49.9);
    console.log(s1);
    console.log(s2);
    s1.isPassed();
    s2.isPassed();

 </script> -->



 <!-- <script>

   // create object
 
     function Book(title, author,pages) {
        this.title=title;
        this.author=author;
        this.pages=pages;

        this.describe=function(){
        console.log("The book" + this.title + "is written by" +  this.author);
       };
     }
       
     const b1= new  Book("ABC", "KHALED", 963);
     const b2= new  Book("DEF", "RIRI", 232);

     b1.describe();
     b2.describe();

 </script> -->

 
 <script>
   function Player(name,score){
    this.name=name;
    this.score=score;

    this.addScore = function(points){
         this.score += points;
    };


      this.checkWinner = function(){
        if(this.score >=100){
            console.log("The winner is:" + this.name)
        }

    };
}

      const p1 = new Player("Khaled", 94);
      const p2 = new Player("Fahad", 93);
      const p3 = new Player("Fares", 43);

    
      
     
      p1.addScore(6);
      p2.addScore(2);
      p3.addScore(34);

      p1.checkWinner();
      p2.checkWinner();
      p3.checkWinner();
     

      


      

 </script>

</body>
</html>