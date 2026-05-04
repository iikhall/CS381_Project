document.getElementById('changeTitle').addEventListener('click', () => {
    const title = document.getElementById('title');
    title.textContent = 'Title Changed!';
    title.style.color = 'blue'; 
});

document.getElementById('addItem').addEventListener('click', () => {
    const newItem = document.createElement('li');
    newItem.textContent = 'New Item';
    document.getElementById('itemList').appendChild(newItem);
});

document.getElementById('toggleHighlight').addEventListener('click', () => {
    document.getElementById('title').classList.toggle('highlight');
});

const itemList = document.getElementById('itemList');

itemList.addEventListener('click', (e) => {
    if (e.target.tagName === 'LI') {
        e.target.classList.toggle('completed');
    }
});

itemList.addEventListener('dblclick', (e) => {
    if (e.target.tagName === 'LI') {
        e.target.remove();
    }
});

function createCards() {
    const container = document.getElementById('cardContainer');
    
    for (let i = 1; i <= 3; i++) {
        const card = document.createElement('div');
        card.className = 'card';
        card.textContent = `Card ${i}`;
        container.appendChild(card);
    }
}

createCards();