<!DOCTYPE html>
<!-- Code By Webdevtrick ( https://webdevtrick.com )-->
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <title>Promo Video List</title>
<!--  <link rel='stylesheet' href='https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css'>  -->
		<link rel="stylesheet" href="/content/assets/css/main.css" />
  <link rel="stylesheet" href="../content/css/dragstyle.css">

</head>
<body>
  <h2>Promo Video List</h2>
  <div class="list">
<!--    <input type="text" class="input" placeholder="Add items in your list"/>
    <span class="add">+</span>  -->
  </div>

<div id="context-menu">
	<div class="item" > Remove from List </div>

</div>




<div class="container">
	<div class="lb-content">
		<section id="content">
  			<div class="8u 12u(medium)" style="padding-top: 20px;">
				<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
      					<ul id="list">
      						<h4>Drag Filenames to reorder videos<br>
      						Double-click to remove item from list</h4>
						<?php 
						   # Make a new text file of videos in ~/Kiosk
						$OUT = shell_exec("mkprolist.sh");
						$filename = "/home/pi/Kiosk/PromoVideos/currprovidlist.txt";
						$fh = fopen($filename, 'r');
						$ln = 1;
						if ($fh) {
						    while (($line = fgets($fh)) !== false) {
//							echo '<li class="draggable" draggable="true" vidName="'.$line.'">'.$line."</li>\n";
						       echo '<li class="draggable" draggable="true">'.$line."</li>\n";
							$ln++;
						}
					    	fclose($fh);
						} else {
					    // error opening the file.
						} 
						?>

					</ul>
				</section>
  			</div>

			<div class="4u 12u(medium)" style="padding-top: 20px;">
				<section class="box feature" style="padding-left: 25px;padding-bottom: 0.5em;padding-right: 25px;">
					<h5>When complete, click "Finish"</h5>
					<button id="showList" class="button icon fa-play" style="margin-bottom: 8px;" value="kioskon">Finish</button>
				<p id="showlist"></p>


				</section>
			</div>
  		</section>
  	</div>

<style> 



html,
body {
  width: 100%;
  height: 100%;
  font-family: "Open Sans", sans-serif;
  padding: 0;
  margin: 0;
}

#context-menu {
  position: fixed;
  z-index: 10000;
  width: 150px;
  background: #1b1a1a;
  border-radius: 5px;
  display: none;
}

#context-menu.item {
  padding: 8px 10px;
  font-size: 15px;
  color: #eee;
  cursor: pointer;
}
#context

#context-menu.visible {
  display: block;
 }

</style>


  <script>


/* const contextMenu = document.getElementById("context-menu");
const scope = document.querySelector("body");

scope.addEventListener("contextmenu", (event) => {
  event.preventDefault();

  const { clientX: mouseX, clientY: mouseY } = event;

  contextMenu.style.top = `${mouseY}px`;
  contextMenu.style.left = `${mouseX}px`;
*/



// Code By Webdevtrick ( https://webdevtrick.com )
var btn = document.querySelector('.add');
var remove = document.querySelector('.draggable');

function dragStart(e) {
  this.style.opacity = '0.4';
  dragSrcEl = this;
  e.dataTransfer.effectAllowed = 'move';
  e.dataTransfer.setData('text/html', this.innerHTML);
};

function dragEnter(e) {
  this.classList.add('over');
}

function dragLeave(e) {
  e.stopPropagation();
  this.classList.remove('over');
}

function dragOver(e) {
  e.preventDefault();
  e.dataTransfer.dropEffect = 'move';
  return false;
}

function dragDrop(e) {
  if (dragSrcEl != this) {
    dragSrcEl.innerHTML = this.innerHTML;
    this.innerHTML = e.dataTransfer.getData('text/html');
  }
  return false;
}

function dragEnd(e) {
  var listItens = document.querySelectorAll('.draggable');
  [].forEach.call(listItens, function(item) {
    item.classList.remove('over');
  });
  this.style.opacity = '1';
}

function addEventsDragAndDrop(el) {
  el.addEventListener('dragstart', dragStart, false);
  el.addEventListener('dragenter', dragEnter, false);
  el.addEventListener('dragover', dragOver, false);
  el.addEventListener('dragleave', dragLeave, false);
  el.addEventListener('drop', dragDrop, false);
  el.addEventListener('dragend', dragEnd, false);
}

var listItens = document.querySelectorAll('.draggable');
[].forEach.call(listItens, function(item) {
  addEventsDragAndDrop(item);
});


function addNewItem() {
  var newItem = document.querySelector('.input').value;
  if (newItem != '') {
    document.querySelector('.input').value = '';
    var li = document.createElement('li');
    var attr = document.createAttribute('draggable');
    var ul = document.querySelector('ul');
    li.className = 'draggable';
    attr.value = 'true';
    li.setAttributeNode(attr);
    li.appendChild(document.createTextNode(newItem));
    ul.appendChild(li);
    addEventsDragAndDrop(li);
  }
}

function remItem() {


}
var btn = document.getElementById("showList");
btn.addEventListener("click", shoList);

// btn.addEventListener('click', addNewItem);

var listItemms = document.getElementById("list").getElementsByTagName("li");
//vidArray = Object.values(listItemms);

//vidArray.foreach(shoList);


function shoList() {
  let txt1 = "";
  let txt2 = "";

  let i = 0; 
  do {
    txt1+= listItemms[i].innerHTML + "<br>";
    txt2+= listItemms[i].innerHTML + ",";
    ++i;
  }while ( i < listItemms.length ) 

//    document.getElementById("showlist").innerHTML = txt;
    var ProList = JSON.stringify(txt2);

//    document.getElementById("showlist").innerHTML = ProList;

   window.location.href = "kioskctl.php?do_what=newprolst&provid=" + txt2;

}  //shoList

function remItem(item) {
  // Remove the selected item
  if (item && item.parentNode) {
    item.parentNode.removeChild(item);
  }
}

// Add a click event to each list item for removing
function addRemoveEvent(el) {
  el.addEventListener('dblclick', function () {
    remItem(el); // Remove the clicked item on double-click
  });
}

function addNewItem() {
  var newItem = document.querySelector('.input').value;
  if (newItem != '') {
    document.querySelector('.input').value = '';
    var li = document.createElement('li');
    var attr = document.createAttribute('draggable');
    var ul = document.querySelector('ul');
    li.className = 'draggable';
    attr.value = 'true';
    li.setAttributeNode(attr);
    li.appendChild(document.createTextNode(newItem));
    ul.appendChild(li);
    addEventsDragAndDrop(li);
    addRemoveEvent(li); // Add remove functionality to the new item
  }
}

// Add remove functionality to all existing items
var listItens = document.querySelectorAll('.draggable');
[].forEach.call(listItens, function(item) {
  addEventsDragAndDrop(item);
  addRemoveEvent(item); // Add remove functionality
});

</script>

</body>
</html>
