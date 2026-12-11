// ==================================
// FOODRESERVE RESTAURANT DATA MODULE
// ==================================


// Step 1: Create an array of restaurants

const restaurants = [

    {
        id: 1,
        name: "Heaven Restaurant",
        location: "Kigali, Kiyovu",
        description: "Enjoy delicious meals in a comfortable environment with quality services and good hospitality."
    },

    {
        id: 2,
        name: "Poivre Noir",
        location: "Kigali, Nyarutarama",
        description: "Experience quality dining with a variety of meals in a welcoming and pleasant atmosphere."
    },

    {
        id: 3,
        name: "Khana Khazana",
        location: "Kigali, Kiyovu",
        description: "Discover delicious Indian cuisine and enjoy a memorable dining experience."
    }

];


// Step 2: Return all restaurants

export function allRestaurants() {

    return restaurants;

}


// Step 3: Add a new restaurant

export function addRestaurant(restaurant) {

    restaurant.id = Date.now();

    restaurants.push(restaurant);

    return restaurant;

}


// Step 4: Update an existing restaurant

export function updateRestaurant(id, changes) {

    const restaurant = restaurants.find(function(item) {

        return item.id === id;

    });

    if (restaurant) {

        Object.assign(restaurant, changes);

    }

}


// Step 5: Delete a restaurant

export function removeRestaurant(id) {

    const index = restaurants.findIndex(function(item) {

        return item.id === id;

    });

    if (index >= 0) {

        restaurants.splice(index, 1);

    }

}