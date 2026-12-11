// ======================================
// FOODRESERVE RESTAURANT USER INTERFACE
// ======================================


// Step 1: Import functions from restaurants.js
import { openModal, wireModal } from './modal.js';
import {
    allRestaurants,
    addRestaurant,
    updateRestaurant,
    removeRestaurant
} from './restaurants.js';


// Step 2: Select the restaurant container

const grid = document.querySelector("#restaurant-grid");


// Step 3: Create a function to display restaurants

export function renderRestaurants() {

    grid.innerHTML = allRestaurants().map(restaurant => `

        <article class="card restaurant-card" data-id="${restaurant.id}">

            <h2>${restaurant.name}</h2>

            <p><strong>Location:</strong> ${restaurant.location}</p>

            <p>${restaurant.description}</p>

            <button data-action="edit">Edit</button>

            <button data-action="delete">Delete</button>

        </article>

    `).join('');

}


// Step 4: Display restaurants when the page loads

renderRestaurants();