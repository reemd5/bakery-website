const message = document.getElementById("message");
const productList = document.getElementById("product-list");
const productDetailModal = document.getElementById("productDetailModal");
const wishlistSidebar = document.getElementById("wishlistSidebar");
const cartSidebar = document.getElementById("cartSidebar");
const checkoutModal = document.getElementById("checkoutModal");

//SHOW THEN HIDE MESSAGE
function handleMessage() {
    message.classList.add("show");
    setTimeout(() => {
        message.classList.remove("show");
    }, 3000);
}

async function getProducts(category) {
    const res = await fetch("get-products.php?category=" + category);
    const data = await res.json();
    return data;
}
// --------------------------------------------------------------------------------------------------------------------------------------------------------------------------


// DISPLAY PRODUCTS IN A SLIDER
let currentCategory = "all";
let mySwiper;

//REMINDER: async tells JS: “This function will return a Promise.”
//await tells JS: “Pause here until the Promise resolves and give me the actual value.”
// getProducts() returns a Promise.
// Using await getProducts() “unwraps” that Promise and gives you the actual array inside.
// After await, you can use the array directly, like looping over products or rendering them.

async function renderProducts(filterCategory = "all") {
    currentCategory = filterCategory;
    productList.innerHTML = "";
    const products = await getProducts(filterCategory);

    if (sortG == true) {
        products.sort((a, b) => b.price - a.price);
    }
    else if (sortS == true) {
        products.sort((a, b) => a.price - b.price);
    }


    products

        .forEach((product) => {
            const cardHTML = `
                    
                    <div class="swiper-slide">
                    <div class="card">
                        <img src="${product.image}" alt="${product.name
                }"  onclick="openModal(${product.product_id})">
                        <div class="card-body">

                            <strong><p class="card-title mb-0">${product.name
                }</p></strong>
                            <h5 class="mb-0 fw-bold">$${product.price.toFixed(
                    2
                )}</h5>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button id="add-to-cart-btn" class="btn btn-lg" onclick="openModal(${product.product_id
                })"><i class="bi bi-cart2"></i></button>
                            <button id="wishlist-btn" class="btn btn-lg" onclick="addToWishlist(${product.product_id
                })"><i class="bi bi-heart"></i></button>
                        </div>
                    
                    </div>
                </div>
            `;
            productList.insertAdjacentHTML("beforeend", cardHTML);
        });
    if (mySwiper) {
        mySwiper.update();
    }
    sortG = false;
    sortS = false;
}
let currentID = null;

// OPEN PRODUCT MODAL
async function openModal(id) {
    currentID = id;
    let opened = false;
    productDetailModal.classList.add("show");
    productDetailModal.classList.add("d-block");

    const products = await getProducts("all");

    products.forEach((product) => {
        if (product.product_id === id) {
            document.getElementById("productDetailImage").setAttribute("src", product.image);
            document.getElementById("productDetailName").innerText = product.name;
            document.getElementById("productDetailPrice").innerHTML = "$" + product.price;
        }
    });
    opened = true;

    if (opened) {
        document.getElementById("btn-close").addEventListener("click", () => {
            productDetailModal.classList.remove("show");
            productDetailModal.classList.remove("d-block");
        });
    }
}
// RESET VALUES
function resetModal() {
    document.getElementById("productQty").value = 1;
    document.getElementById("productDetailNote").value = "";
    document.querySelectorAll("input[name='type']").forEach(el => {
        el.checked = el.defaultChecked;
    });

    document.querySelectorAll("input[name='size']").forEach(el => {
        el.checked = el.defaultChecked;
    });


}

// PRICE SORT
let sortG = false;
let sortS = false;

async function sortGreater() {
    sortG = true;
    renderProducts(currentCategory);
}
async function sortSmaller() {
    sortS = true;
    renderProducts(currentCategory);
}

window.onload = function () {
    handleHeader();
    setTimeout(() => {
        openSignUp();
    }, 2000);


    renderProducts("all");
    renderCart();
    renderWishlist();

    mySwiper = new Swiper(".mySwiper", {
        slidesPerView: 4,
        spaceBetween: 20,
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        breakpoints: {
            0: { slidesPerView: 1 },
            320: { slidesPerView: 2 },
            576: { slidesPerView: 3 },
            768: { slidesPerView: 4 },
            992: { slidesPerView: 5 },
        },
    });
};

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------

//HANDLE HEADER ICONS:
async function openWishlist() {

    const isLoggedIn = await checkLogin();
    if (!isLoggedIn) {
        message.innerText = "Please log in to access the wishlist.";
        message.style.backgroundColor = "var(--error)";
        handleMessage();
        return;
    }

    if (wishlist.length === 0) {
        message.innerText = "Wishlist is Empty!";
        message.style.backgroundColor = "var(--error)";
        handleMessage();
        return;
    }
    cartSidebar.classList.remove("block");
    wishlistSidebar.classList.toggle("block");
}

async function openCart() {

    const isLoggedIn = await checkLogin();
    if (!isLoggedIn) {
        message.innerText = "Please log in to access the cart.";
        message.style.backgroundColor = "var(--error)";
        handleMessage();
        return;
    }
    if (cart.length === 0) {
        message.innerText = "Cart is Empty!";
        message.style.backgroundColor = "var(--error)";
        handleMessage();
        return;
    }
    wishlistSidebar.classList.remove("block");
    cartSidebar.classList.toggle("block");
}

// SHOW/HIDE SIGNUP/LOGIN/LOGOUT
async function handleHeader() {
    const isLoggedIn = await checkLogin();
    if (isLoggedIn) {
        document.getElementById("register-buttons").classList.add("d-none");
        document.getElementById("logout-button").classList.remove("d-none");
    }
    else {
        document.getElementById("register-buttons").classList.remove("d-none");
        document.getElementById("logout-button").classList.add("d-none");

    }
}

// ----------------------------------------------------------------------------------------------------------------------------------------------------


// WISHLIST
let wishlist = [];

async function addToWishlist(id) {
    const isLoggedIn = await checkLogin();
    if (!isLoggedIn) {
        message.innerText = "Please log in before adding to wishlist.";
        message.style.backgroundColor = "var(--error)";
        handleMessage();
        return;
    }
    //   const products = await getProducts("all");
    //   const product = products.find((p) => p.product_id === id);
    //   if (!wishlist.some((p) => p.product_id === id)) {
    //     wishlist.push(product);
    //     message.innerText = "Product added to wishlist!";
    //     message.style.backgroundColor = "var(--success)";
    //   } else {
    //     message.innerText = "Product already in wishlist!";
    //     message.style.backgroundColor = "var(--error)";
    //   }
    //   renderWishlist();
    //   handleMessage();
    const res = await fetch(`wishlist.php?action=add&product_id=${id}`);
    const data = await res.json();
    message.innerText = data.message;
    message.style.backgroundColor = data.color;
    handleMessage();
    renderWishlist();
}



async function renderWishlist(id) {

    const res = await fetch(`wishlist.php?action=display&product_id=${id}`);
    const data = await res.json();

    if (data.logged === false) {
        return;
    }
    wishlist = data.wishlist;

    if (wishlist.length == 0) {
        wishlistSidebar.classList.remove("block");
    }
    const headerHTML = `<div class="row d-flex justify-content-center align-items-center"> 
                            <div class="col"> 
                            <h4 class="mb-0 pt-2">WishList</h4>
                            </div>
                            <div class="col text-end"> 
                            <button type="button" class="btn-close" aria-label="Close" id="wishlist-close-btn"></button>
                            </div>
                        </div><hr>`;
    wishlistSidebar.innerHTML = headerHTML;

    // console.log(wishlist);


    wishlist.forEach((product) => {

        const wishlistHTML = `
                
               <div class="row d-flex justify-content-center align-items-center" style="cursor:pointer;">
                    <div class="col-4">
                        <img src="${product.image}" alt="image" width="60" height="60" style="border-radius: 10px;">
                    </div>
                    <div class="col-6"  onclick="openModal(${product.product_id})">
                        <h6>${product.name}</h6>
                    </div>
                    <div class="col-2">
                        <button class="btn" style="color: hsl(357, 84%, 53%); background-color: transparent;" onclick="removeFromWishlist(${product.product_id})"><i class="bi bi-trash3"></i></button>
                    </div>
                </div><hr>
        `;
        wishlistSidebar.insertAdjacentHTML("beforeend", wishlistHTML);

    });
    document.getElementById("wishlist-close-btn").addEventListener("click", () => {
        wishlistSidebar.classList.remove("block");
    });
}

async function removeFromWishlist(id) {
    // const newWishlist = wishlist.filter((product) => product.product_id != id);
    // wishlist.length = 0;
    // wishlist.push(...newWishlist);

    // renderWishlist();
    // if (wishlist.length==0){
    //     wishlistSidebar.classList.remove("block");
    // }

    const res = await fetch(`wishlist.php?action=remove&product_id=${id}`);
    const data = await res.json();
    message.innerText = data.message;
    message.style.backgroundColor = data.color;
    handleMessage();
    renderWishlist();

}

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------

// CART
let total = 0;
async function removeFromCart(id, size, type, note) {
    // cart = cart
    //     .map(product => {
    //         if (product.product_id === id) { 
    //             if (product.quantity > 1) {
    //                 return {...product, quantity: product.quantity - 1};
    //             } else {
    //                 return null;
    //             }
    //         }
    //         return product;
    //     })
    //     .filter(product => product !== null);

    // renderCart();

    const res = await fetch(`cart.php?action=remove&product_id=${id}&size=${size}&type=${type}&note=${note}`);
    const data = await res.json();
    message.innerText = data.message;
    message.style.backgroundColor = data.color;
    handleMessage();
    renderCart();
}


async function addToCart() {
    const isLoggedIn = await checkLogin();
    if (!isLoggedIn) {
        message.innerText = "Please log in before adding to cart.";
        message.style.backgroundColor = "var(--error)";
        handleMessage();
        productDetailModal.classList.remove("show");
        productDetailModal.classList.remove("d-block");

        return;
    }
    const products = await getProducts("all");

    const sizeEl = document.querySelector('input[name="size"]:checked');
    const typeEl = document.querySelector('input[name="type"]:checked');
    const size = sizeEl ? sizeEl.value : "";
    const type = typeEl ? typeEl.value : "";

    let price = document.getElementById("productDetailPrice");
    // console.log(price);

    const note = document.getElementById("productDetailNote").value;
    const quantity = parseInt(document.getElementById("productQty").value) || 1;

    // const baseProduct = products.find(p => p.product_id === currentID);
    // const product = {
    //     ...baseProduct,
    //     quantity: quantity,
    //     note: note,
    //     size: size,
    //     type: type,

    // };

    // const existingProduct = cart.find(p =>
    //     p.product_id === product.product_id &&
    //     p.size === product.size &&
    //     p.type === product.type &&
    //     p.note === product.note
    // );

    // if (existingProduct) {
    //     existingProduct.quantity += product.quantity;
    // } else {
    //     cart.push(product);
    // }


    // message.innerText = "Product added to cart!";
    // message.style.backgroundColor = "var(--success)";
    // handleMessage();


    const res = await fetch(`cart.php?action=add&product_id=${currentID}&size=${size}&type=${type}&note=${note}&price=${price}&quantity=${quantity}`);
    const data = await res.json();
    message.innerText = data.message;
    message.style.backgroundColor = data.color;
    handleMessage();
    renderCart();
}
let cart = [];
async function renderCart() {

    const res = await fetch(`cart.php?action=display`);
    const data = await res.json();
    if (data.logged === false) {
        return;
    }
    cart = data.cart;


    if (cart.length == 0) {
        cartSidebar.classList.remove("block");
        return;
    }
    const headerHTML = `
<div class="row d-flex align-items-center">
    <div class="col">
        <h4 class="mb-0 pt-2">Cart</h4>
    </div>
    <div class="col-auto">
        <button type="button" class="btn-close" aria-label="Close" id="cart-close-btn"></button>
    </div>

</div>
<hr>`;
    cartSidebar.innerHTML = headerHTML;

    total = 0;
    cart.forEach((product) => {
        const p = parseFloat(product.price) * product.quantity;
        total += p;
        const cartHTML = `
               <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-4 col-sm-3">
                        <img src="${product.image}" alt="image" width="120" height="120" style="border-radius: 10px;">
                    </div>
                    <div class="col-8 col-sm-9 text-end">
                        <h6>${product.name}</h6>
                        <p class="mb-0">$${product.price.toFixed(2)}</p>
                        <p class="mb-0">Quantity: ${product.quantity}</p>
                        <small class="mb-0" id="description">${product.size}  ${product.type}</small><br/>
                        <small class="mb-0 d-block text-wrap">${product.note}</small><br/>
                        <button class="btn" style="color: hsl(357, 84%, 53%); background-color: transparent;"
                        onclick="removeFromCart(${product.product_id}, '${product.size}', '${product.type}', '${product.note}')">
                        
                        Remove</button>
                    </div>
                </div>

                <hr>
        `;

        cartSidebar.insertAdjacentHTML("beforeend", cartHTML);




        productDetailModal.classList.remove("show");
        productDetailModal.classList.remove("d-block");
        resetModal();
    });
    const totalHTML = `
    <div class="row">
        <h5 class="text-end">Total: $${total.toFixed(2)}</h5>
    </div>
    <div class="row d-flex justify-content-end align-items-end">
        <button class="btn" id="checkout-btn" style="width:150px; height: 40px; background-color: #ec202b; color:white;">Checkout</button>
    </div>
`;






    document.getElementById("cart-close-btn").addEventListener("click", () => {
        cartSidebar.classList.remove("block");
    })

    cartSidebar.insertAdjacentHTML("beforeend", totalHTML);

    document.getElementById("checkout-btn").addEventListener("click", () => {

        document.getElementById("checkout-close-btn").addEventListener("click", () => {
            checkoutModal.classList.remove("show");
            checkoutModal.classList.remove("d-block");
        })
        cartSidebar.classList.remove("block");
        checkoutModal.classList.add("show");
        checkoutModal.classList.add("d-block");

        document.getElementById("checkout-submit-btn").addEventListener("click", async () => {

            const location = document.getElementById("location").value;
            if (!location) {
                document.getElementById("error").innerText = "Please fill all required fields."
            }
            else {
                checkoutModal.classList.remove("show");
                checkoutModal.classList.remove("d-block");
                // message.innerText = "Order placed successfully!";
                // message.style.backgroundColor = "var(--success)";
                // cart = [];
                // handleMessage();
                // return;
                const res2 = await fetch(`checkout.php?location=${location}`);
                const data2 = await res2.json();
                message.innerText = data2.message;
                message.style.backgroundColor = data2.color;
                handleMessage();
                renderCart();
                setTimeout(() => {

                    window.open(`receipt.php?order_id=${data2.order_id}`, '_blank');
                }, 1000);

            }
        })
    })

}


//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------

//AUTH

// CHECK IF USER IS LOGGED IN
async function checkLogin() {
    const res = await fetch("auth/check-login.php");
    const data = await res.json();
    return data.loggedIn;
}

function openLogOut() {
    const modal = document.getElementById("logoutModal");
    modal.classList.add("show");
    modal.classList.add("d-block");
}


document.getElementById("logoutForm").addEventListener("submit", function (e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch("auth/logout-action.php", {
        method: "POST",
        body: formData,
    })
        .then((response) => response.json())
        .then((data) => {
            const message = document.getElementById("message");
            message.innerText = data.message;
            message.style.backgroundColor = data.color;
            handleMessage();
            if (data.success) {
                setTimeout(() => {
                    window.location.href = "index.php";
                }, 1000);
            }

        });
});


async function openSignUp() {
    const isLoggedIn = await checkLogin();
    if (isLoggedIn) {
        return;
    }
    closeLogIn();
    const modal = document.getElementById("signupModal");
    modal.classList.add("show");
    modal.classList.add("d-block");
}

document.getElementById("signupForm").addEventListener("submit", function (e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch("auth/signup-action.php", {
        method: "POST",
        body: formData,
    })
        .then((response) => response.json())
        .then((data) => {
            const message = document.getElementById("message");
            message.innerText = data.message;
            message.style.backgroundColor = data.color;
            handleMessage();
            if (data.success) {
                setTimeout(() => openLogIn(), 1000);
            }
        });
});

async function openLogIn() {
    const isLoggedIn = await checkLogin();
    if (isLoggedIn) {
        return;
    }
    closeSignUp();
    const modal = document.getElementById("loginModal");
    modal.classList.add("show");
    modal.classList.add("d-block");
}

document.getElementById("loginForm").addEventListener("submit", function (e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch("auth/login-action.php", {
        method: "POST",
        body: formData,
    })
        .then((response) => response.json())
        .then((data) => {
            const message = document.getElementById("message");
            message.innerText = data.message;
            message.style.backgroundColor = data.color;
            handleMessage();
            if (data.success) {
                setTimeout(() => {
                    window.location.href = "index.php";
                }, 1000);
            }
        });
});

function closeSignUp() {
    const modal = document.getElementById("signupModal");
    modal.classList.remove("show");
    modal.classList.remove("d-block");
}
function closeLogIn() {
    const modal = document.getElementById("loginModal");
    modal.classList.remove("show");
    modal.classList.remove("d-block");
}
function closeLogOut() {
    const modal = document.getElementById("logoutModal");
    modal.classList.remove("show");
    modal.classList.remove("d-block");
}

// ------------------------------------------------------------------------------------------------------------------------------------------------------

// ON SCROLL MAKE SECTIONS SHOW 
const fadeSections = document.querySelectorAll(".fade-section");
const observer = new IntersectionObserver(
    (entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add("visible");

                const yearsEl = entry.target.querySelector("#years-count");
                if (yearsEl) {
                    let count = 0;
                    const intervalId = setInterval(() => {
                        count++;
                        yearsEl.innerText = count;
                        if (count === 30) {
                            clearInterval(intervalId);
                        }
                    }, 100);
                }
                observer.unobserve(entry.target);
            }
        });
    },
    { threshold: 0.2 }
);
fadeSections.forEach((section) => observer.observe(section));

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lastOrder() {
    document.getElementById("last-order-btn").addEventListener("click", async () => {
        const res = await fetch('last-order.php');
        const data = await res.json();

        if (data.success) {
            window.open(`receipt.php?order_id=${data.order_id}`, '_blank');
        } else {
            message.innerText = data.message;
            message.style.backgroundColor = data.color;
            handleMessage();
            return;
        }
    });
}
