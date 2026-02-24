// // Product Data
// const products = [
//   // baby girl(15)
//   {id:1, name:"Floral Frock", price:18, color:"Pink", brand:"Carter's", category:"Baby Girl", img:"images/shp1.png"},
//   {id:2, name:"Soft Romper", price:14, color:"White", brand:"Mothercare", category:"Baby Girl", img:"images/shp2.png"},
//   {id:3, name:"Printed Onesie", price:12, color:"Yellow", brand:"H&M Kids", category:"Baby Girl", img:"images/shp3.png"},
//   {id:4, name:"Baby Girl Skirt", price:20, color:"Red", brand:"Gap Kids", category:"Baby Girl", img:"images/shp4.png"},
//   {id:5, name:"Cotton Bodysuit", price:15, color:"Purple", brand:"Zara Kids", category:"Baby Girl", img:"images/shp5.png"},
//   {id:6, name:"Polka Dot Dress", price:22, color:"Blue", brand:"Next Kids", category:"Baby Girl", img:"shp6.jpeg"},
//   {id:7, name:"Baby Girl Pajama", price:16, color:"Pink", brand:"Old Navy", category:"Baby Girl", img:"shp7.jpeg"},
//   {id:8, name:"Baby Girl Jumpsuit", price:19, color:"Orange", brand:"Carter's", category:"Baby Girl", img:"images/shp8.jpeg"},
//   {id:9, name:"Sleeveless Top", price:13, color:"Yellow", brand:"H&M Kids", category:"Baby Girl", img:"images/shp9.jpeg"},
//   {id:10, name:"Baby Girl Tights", price:11, color:"Grey", brand:"Gap Kids", category:"Baby Girl", img:"images/shp10.png"},
//   {id:11, name:"Baby Girl Shorts", price:14, color:"Pink", brand:"Mothercare", category:"Baby Girl", img:"images/shp11.jpeg"},
//   {id:12, name:"Frill Top", price:17, color:"Green", brand:"Zara Kids", category:"Baby Girl", img:"images/shp12.jpeg"},
//   {id:13, name:"Baby Girl Jacket", price:25, color:"Brown", brand:"Next Kids", category:"Baby Girl", img:"images/shp13.jpeg"},
//   {id:14, name:"Printed Leggings", price:15, color:"White", brand:"Old Navy", category:"Baby Girl", img:"images/shp14.jpeg"},
//   {id:15, name:"Baby Girl Sweater", price:23, color:"Pink", brand:"Carter's", category:"Baby Girl", img:"images/shp15.jpeg"},

//   // 👶 Baby Boy (15)
//   {id:16, name:"Baby Boy Romper", price:14, color:"Blue", brand:"Carter's", category:"Baby Boy", img:"/frontend/images/shp16.jpeg"},
//   {id:17, name:"Striped Onesie", price:12, color:"Grey", brand:"Mothercare", category:"Baby Boy", img:"/frontend/images/shp17.png"},
//   {id:18, name:"Cotton T-shirt", price:10, color:"White", brand:"H&M Kids", category:"Baby Boy", img:"/frontend/images/shp18.png"},
//   {id:19, name:"Denim Dungaree", price:20, color:"Blue", brand:"Gap Kids", category:"Baby Boy", img:"/frontend/images/shp19.png"},
//   {id:20, name:"Baby Boy Hoodie", price:22, color:"Black", brand:"Zara Kids", category:"Baby Boy", img:"/frontend/images/shp20.png"},
//   {id:21, name:"Printed Pajama Set", price:16, color:"Yellow", brand:"Next Kids", category:"Baby Boy", img:"/frontend/images/shp21.png"},
//   {id:22, name:"Baby Boy Shorts", price:13, color:"Green", brand:"Old Navy", category:"Baby Boy", img:"/frontend/images/shp22.png"},
//   {id:23, name:"Casual Shirt", price:18, color:"Red", brand:"Carter's", category:"Baby Boy", img:"/frontend/images/shp23.png"},
//   {id:24, name:"Baby Boy Blazer", price:26, color:"Grey", brand:"H&M Kids", category:"Baby Boy", img:"/frontend/images/shp24.png"},
//   {id:25, name:"Baby Boy Joggers", price:15, color:"Black", brand:"Gap Kids", category:"Baby Boy", img:"/frontend/images/shp25.png"},
//   {id:26, name:"Full Sleeve Romper", price:19, color:"White", brand:"Mothercare", category:"Baby Boy", img:"/frontend/images/shp26.png"},
//   {id:27, name:"Printed Sweatshirt", price:21, color:"Orange", brand:"Zara Kids", category:"Baby Boy", img:"/frontend/images/shp27.png"},
//   {id:28, name:"Baby Boy Cap", price:9, color:"Blue", brand:"Next Kids", category:"Baby Boy", img:"/frontend/images/shp28.png"},
//   {id:29, name:"Baby Boy Socks", price:8, color:"Grey", brand:"Old Navy", category:"Baby Boy", img:"/frontend/images/shp29.png"},
//   {id:30, name:"Baby Boy Jacket", price:24, color:"Brown", brand:"Carter's", category:"Baby Boy", img:"/frontend/images/shp30.png"},

//   // 🧒 Toddler Girl (15)
//   {id:31, name:"Toddler Girl Frock", price:20, color:"Pink", brand:"Gap Kids", category:"Toddler Girl", img:"/frontend/images/shp31.png"},
//   {id:32, name:"Toddler Girl Top", price:15, color:"Purple", brand:"H&M Kids", category:"Toddler Girl", img:"/frontend/images/shp32.png"},
//   {id:33, name:"Toddler Girl Leggings", price:14, color:"Grey", brand:"Zara Kids", category:"Toddler Girl", img:"/frontend/images/shp33.png"},
//   {id:34, name:"Toddler Girl Skirt", price:18, color:"Yellow", brand:"Next Kids", category:"Toddler Girl", img:"/frontend/images/shp34.png"},
//   {id:35, name:"Toddler Girl Dress", price:22, color:"Red", brand:"Old Navy", category:"Toddler Girl", img:"/frontend/images/shp35.png"},
//   {id:36, name:"Toddler Girl Jacket", price:26, color:"Blue", brand:"Mothercare", category:"Toddler Girl", img:"/frontend/images/shp36.png"},
//   {id:37, name:"Toddler Girl Pajama", price:17, color:"Pink", brand:"Carter's", category:"Toddler Girl", img:"/frontend/images/shp37.png"},
//   {id:38, name:"Toddler Girl Hoodie", price:23, color:"White", brand:"Gap Kids", category:"Toddler Girl", img:"/frontend/images/shp38.png"},
//   {id:39, name:"Toddler Girl Jeans", price:19, color:"Blue", brand:"Zara Kids", category:"Toddler Girl", img:"/frontend/images/shp39.png"},
//   {id:40, name:"Toddler Girl Shorts", price:13, color:"Orange", brand:"H&M Kids", category:"Toddler Girl", img:"/frontend/images/shp40.png"},
//   {id:41, name:"Toddler Girl Sweater", price:25, color:"Brown", brand:"Next Kids", category:"Toddler Girl", img:"/frontend/images/shp31.png"},
//   {id:42, name:"Toddler Girl Tights", price:12, color:"Green", brand:"Old Navy", category:"Toddler Girl", img:"/frontend/images/shp32.png"},
//   {id:43, name:"Toddler Girl Blouse", price:16, color:"Pink", brand:"Carter's", category:"Toddler Girl", img:"/frontend/images/shp33.png"},
//   {id:44, name:"Toddler Girl Coat", price:28, color:"Black", brand:"Mothercare", category:"Toddler Girl", img:"/frontend/images/shp34.png"},
//   {id:45, name:"Toddler Girl Jumpsuit", price:21, color:"Grey", brand:"Gap Kids", category:"Toddler Girl", img:"/frontend/images/shp35.png"},

//   // 🧒 Toddler Boy (15)
//   {id:46, name:"Toddler Boy T-shirt", price:15, color:"Blue", brand:"Old Navy", category:"Toddler Boy", img:"/frontend/images/shp15.jpeg"},
//   {id:47, name:"Toddler Boy Shorts", price:13, color:"Grey", brand:"Carter's", category:"Toddler Boy", img:"/frontend/images/shp1.png"},
//   {id:48, name:"Toddler Boy Hoodie", price:22, color:"Black", brand:"H&M Kids", category:"Toddler Boy", img:"/frontend/images/shp2.png"},
//   {id:49, name:"Toddler Boy Jacket", price:26, color:"Brown", brand:"Zara Kids", category:"Toddler Boy", img:"/frontend/images/shp3.png"},
//   {id:50, name:"Toddler Boy Jeans", price:20, color:"Blue", brand:"Gap Kids", category:"Toddler Boy", img:"/frontend/images/shp39.png"},
//   {id:51, name:"Toddler Boy Pajama", price:16, color:"Green", brand:"Mothercare", category:"Toddler Boy", img:"/frontend/images/shp5.png"},
//   {id:52, name:"Toddler Boy Sweatshirt", price:21, color:"Red", brand:"Next Kids", category:"Toddler Boy", img:"/frontend/images/shp6.jpeg"},
//   {id:53, name:"Toddler Boy Polo Shirt", price:19, color:"White", brand:"Carter's", category:"Toddler Boy", img:"/frontend/images/shp7.jpeg"},
//   {id:54, name:"Toddler Boy Blazer", price:28, color:"Grey", brand:"Zara Kids", category:"Toddler Boy", img:"/frontend/images/shp8.jpeg"},
//   {id:55, name:"Toddler Boy Joggers", price:18, color:"Black", brand:"Old Navy", category:"Toddler Boy", img:"/frontend/images/shp9.jpeg"},
//   {id:56, name:"Toddler Boy Vest", price:14, color:"Blue", brand:"Gap Kids", category:"Toddler Boy", img:"/frontend/images/shp10.png"},
//   {id:57, name:"Toddler Boy Cap", price:10, color:"Orange", brand:"H&M Kids", category:"Toddler Boy", img:"/frontend/images/shp11.jpeg"},
//   {id:58, name:"Toddler Boy Socks", price:9, color:"White", brand:"Next Kids", category:"Toddler Boy", img:"/frontend/images/shp12.jpeg"},
//   {id:59, name:"Toddler Boy Coat", price:30, color:"Brown", brand:"Mothercare", category:"Toddler Boy", img:"/frontend/images/shp13.jpeg"},
//   {id:60, name:"Toddler Boy Shirt", price:17, color:"Yellow", brand:"Carter's", category:"Toddler Boy", img:"/frontend/images/shp14.jpeg"},

//   // maternity wear(20)
//   {id: 61, category: "Maternity Baby", name: "Newborn Romper Set", price: 18, color: "White", brand: "Carter's", img: "/frontend/images/shp15.jpeg"},
//   {id: 62, category: "Maternity Baby", name: "Baby Swaddle Blanket", price: 15, color: "Pink", brand: "Mothercare", img: "/frontend/images/shp1.png"},
//   {id: 63, category: "Maternity Baby", name: "Infant Mittens & Cap", price: 8, color: "Blue", brand: "H&M Baby", img: "/frontend/images/shp2.png"},
//   {id: 64, category: "Maternity Baby", name: "Soft Bibs Pack of 3", price: 12, color: "Yellow", brand: "Gap Baby", img: "/frontend/images/shp22.png"},
//   {id: 65, category: "Maternity Baby", name: "Feeding Bottle Set", price: 20, color: "Transparent", brand: "Philips Avent", img: "/frontend/images/shp16.jpeg"},
//   {id: 66, category: "Maternity Baby", name: "Diaper Bag Backpack", price: 35, color: "Grey", brand: "Mee Mee", img: "/frontend/images/shp17.png"},
//   {id: 67, category: "Maternity Baby", name: "Baby Bath Towel", price: 14, color: "White", brand: "Chicco", img: "/frontend/images/shp11.jpeg"},
//   {id: 68, category: "Maternity Baby", name: "Baby Socks Pack", price: 10, color: "Mixed", brand: "Mothercare", img: "/frontend/images/shp12.jpeg"},
//   {id: 69, category: "Maternity Baby", name: "Newborn Booties", price: 11, color: "Pink", brand: "Carter's", img: "/frontend/images/shp13.jpeg"},
//   {id: 70, category: "Maternity Baby", name: "Burp Cloth Set", price: 9, color: "White", brand: "H&M Baby", img: "/frontend/images/shp15.jpeg"},
//   {id: 71, category: "Maternity Baby", name: "Soft Plush Toy", price: 16, color: "Brown", brand: "Fisher Price", img: "/frontend/images/shp14.jpeg"},
//   {id: 72, category: "Maternity Baby", name: "Portable Changing Mat", price: 18, color: "Blue", brand: "Mee Mee", img: "/frontend/images/shp19.png"},
//   {id: 73, category: "Maternity Baby", name: "Baby Rattle Set", price: 13, color: "Multicolor", brand: "Chicco", img: "/frontend/images/shp26.png"},
//   {id: 74, category: "Maternity Baby", name: "Newborn Pajama Set", price: 19, color: "Yellow", brand: "Gap Baby", img: "/frontend/images/shp23.png"},
//   {id: 75, category: "Maternity Baby", name: "Organic Cotton Onesie", price: 17, color: "Green", brand: "H&M Baby", img: "/frontend/images/shp27.png"},
//   {id: 76, category: "Maternity Baby", name: "Baby Blanket Quilt", price: 22, color: "White", brand: "Mothercare", img: "/frontend/images/shp28.png"},
//   {id: 77, category: "Maternity Baby", name: "Infant Sleeping Bag", price: 25, color: "Grey", brand: "Mee Mee", img: "/frontend/images/shp30.png"},
//   {id: 78, category: "Maternity Baby", name: "Baby Bath Set", price: 28, color: "Blue", brand: "Chicco", img: "/frontend/images/shp1.png"},
//   {id: 79, category: "Maternity Baby", name: "Teething Ring Pack", price: 12, color: "Multicolor", brand: "Fisher Price", img: "/frontend/images/shp2.png"},
//   {id: 80, category: "Maternity Baby", name: "Baby Carrier Wrap", price: 30, color: "Brown", brand: "Ergobaby", img: "/frontend/images/shp3.png"},

//   // girls products(30)
//   {id: 81, category: "Girls", name: "Floral Frock", price: 20, color: "Pink", brand: "Carter's", img: "/frontend/images/shp1.png"},
//   {id: 82, category: "Girls", name: "Denim Skirt", price: 18, color: "Blue", brand: "H&M Kids", img: "/frontend/images/shp2.png"},
//   {id: 83, category: "Girls", name: "Cotton Leggings", price: 12, color: "Black", brand: "Gap Kids", img: "/frontend/images/shp3.png"},
//   {id: 84, category: "Girls", name: "Party Dress", price: 28, color: "Red", brand: "Zara Kids", img: "/frontend/images/shp4.jpeg"},
//   {id: 85, category: "Girls", name: "Printed T-shirt", price: 14, color: "White", brand: "Nike Kids", img: "/frontend/images/shp5.jpeg"},
//   {id: 86, category: "Girls", name: "Woolen Sweater", price: 25, color: "Grey", brand: "H&M Kids", img: "/frontend/images/shp6.jpeg"},
//   {id: 87, category: "Girls", name: "Summer Shorts", price: 15, color: "Yellow", brand: "Adidas Kids", img: "/frontend/images/shp7.jpeg"},
//   {id: 88, category: "Girls", name: "Polka Dot Dress", price: 22, color: "Blue", brand: "Carter's", img: "/frontend/images/shp8.jpeg"},
//   {id: 89, category: "Girls", name: "Ethnic Kurti", price: 26, color: "Pink", brand: "FabIndia Kids", img: "/frontend/images/shp9.jpeg"},
//   {id: 90, category: "Girls", name: "Sequin Party Top", price: 30, color: "Gold", brand: "Zara Kids", img: "/frontend/images/shp10.png"},
//   {id: 91, category: "Girls", name: "Hoodie Jacket", price: 24, color: "Purple", brand: "Nike Kids", img: "/frontend/images/shp11.jpeg"},
//   {id: 92, category: "Girls", name: "Striped Dress", price: 21, color: "Orange", brand: "H&M Kids", img: "/frontend/images/shp12.jpeg"},
//   {id: 93, category: "Girls", name: "Casual Jeans", price: 23, color: "Blue", brand: "Levi's Kids", img: "/frontend/images/shp13.jpeg"},
//   {id: 94, category: "Girls", name: "Ankle Boots", price: 27, color: "Brown", brand: "Zara Kids", img: "/frontend/images/shp14.jpeg"},
//   {id: 95, category: "Girls", name: "Raincoat", price: 19, color: "Yellow", brand: "H&M Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 96, category: "Girls", name: "Cardigan", price: 22, color: "Pink", brand: "Gap Kids", img: "/frontend/images/shp16.jpeg"},
//   {id: 97, category: "Girls", name: "Graphic Tee", price: 13, color: "White", brand: "Nike Kids", img: "/frontend/images/shp17.png"},
//   {id: 98, category: "Girls", name: "Dungaree Dress", price: 26, color: "Blue", brand: "Carter's", img: "/frontend/images/shp18.png"},
//   {id: 99, category: "Girls", name: "Frilled Top", price: 16, color: "Pink", brand: "Zara Kids", img: "/frontend/images/shp19.png"},
//   {id: 100, category: "Girls", name: "Printed Shorts", price: 15, color: "Red", brand: "Adidas Kids", img: "/frontend/images/shp20.png"},
//   {id: 101, category: "Girls", name: "Denim Jacket", price: 29, color: "Blue", brand: "Levi's Kids", img: "/frontend/images/shp21.png"},
//   {id: 102, category: "Girls", name: "Winter Coat", price: 34, color: "Grey", brand: "H&M Kids", img: "/frontend/images/shp21.png"},
//   {id: 103, category: "Girls", name: "Fluffy Sweater", price: 28, color: "White", brand: "Gap Kids", img: "/frontend/images/shp22.png"},
//   {id: 104, category: "Girls", name: "Sports Tracksuit", price: 32, color: "Black", brand: "Adidas Kids", img: "/frontend/images/shp23.png"},
//   {id: 105, category: "Girls", name: "Casual Tunic", price: 20, color: "Purple", brand: "FabIndia Kids", img: "/frontend/images/shp24.png"},
//   {id: 106, category: "Girls", name: "Pleated Skirt", price: 18, color: "Green", brand: "Zara Kids", img: "/frontend/images/shp25.png"},
//   {id: 107, category: "Girls", name: "Fur Jacket", price: 33, color: "Brown", brand: "Gucci Kids", img: "/frontend/images/shp26.png"},
//   {id: 108, category: "Girls", name: "Ankle Leggings", price: 14, color: "Grey", brand: "Nike Kids", img: "/frontend/images/shp27.png"},
//   {id: 109, category: "Girls", name: "Peplum Top", price: 17, color: "Pink", brand: "H&M Kids", img: "/frontend/images/shp28.png"},
//   {id: 110, category: "Girls", name: "Festive Lehenga", price: 38, color: "Red", brand: "Biba Kids", img: "/frontend/images/shp29.png"},

//   // boys products(30)
//   {id: 111, category: "Boys", name: "Casual T-shirt", price: 15, color: "Blue", brand: "Nike Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 112, category: "Boys", name: "Denim Jeans", price: 22, color: "Blue", brand: "Levi's Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 113, category: "Boys", name: "Hoodie Sweatshirt", price: 25, color: "Grey", brand: "Adidas Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 114, category: "Boys", name: "Cargo Shorts", price: 18, color: "Green", brand: "H&M Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 115, category: "Boys", name: "Formal Shirt", price: 20, color: "White", brand: "Zara Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 116, category: "Boys", name: "Sports Tracksuit", price: 30, color: "Black", brand: "Nike Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 117, category: "Boys", name: "Winter Jacket", price: 35, color: "Brown", brand: "North Face Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 118, category: "Boys", name: "Printed Polo Shirt", price: 17, color: "Yellow", brand: "Gap Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 119, category: "Boys", name: "Denim Jacket", price: 28, color: "Blue", brand: "Levi's Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 120, category: "Boys", name: "School Uniform Pants", price: 19, color: "Grey", brand: "H&M Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 121, category: "Boys", name: "Sweater Vest", price: 23, color: "Brown", brand: "Zara Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 122, category: "Boys", name: "Baseball Cap", price: 12, color: "Red", brand: "Nike Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 123, category: "Boys", name: "Striped Shirt", price: 21, color: "Blue", brand: "H&M Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 124, category: "Boys", name: "Casual Shorts", price: 16, color: "Beige", brand: "Gap Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 125, category: "Boys", name: "Rain Jacket", price: 27, color: "Yellow", brand: "North Face Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 126, category: "Boys", name: "Graphic Hoodie", price: 24, color: "Black", brand: "Adidas Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 127, category: "Boys", name: "Formal Blazer", price: 40, color: "Navy", brand: "Zara Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 128, category: "Boys", name: "Sports Shorts", price: 14, color: "Grey", brand: "Nike Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 129, category: "Boys", name: "Printed T-shirt", price: 13, color: "White", brand: "Gap Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 130, category: "Boys", name: "Hooded Jacket", price: 26, color: "Blue", brand: "Levi's Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 131, category: "Boys", name: "Sweatpants", price: 20, color: "Grey", brand: "Adidas Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 132, category: "Boys", name: "Party Blazer", price: 38, color: "Black", brand: "Gucci Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 133, category: "Boys", name: "Casual Kurta", price: 22, color: "White", brand: "FabIndia Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 134, category: "Boys", name: "Winter Coat", price: 36, color: "Brown", brand: "North Face Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 135, category: "Boys", name: "Sports Jersey", price: 18, color: "Red", brand: "Adidas Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 136, category: "Boys", name: "Puffer Jacket", price: 32, color: "Blue", brand: "Nike Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 137, category: "Boys", name: "Casual Hoodie", price: 23, color: "Grey", brand: "Gap Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 138, category: "Boys", name: "Sleeveless Jacket", price: 29, color: "Navy", brand: "Zara Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 139, category: "Boys", name: "Festive Sherwani", price: 45, color: "Gold", brand: "Biba Kids", img: "/frontend/images/shp15.jpeg"},
//   {id: 140, category: "Boys", name: "Sports Shoes", price: 35, color: "White", brand: "Nike Kids", img: "/frontend/images/shp15.jpeg"},

// ];
  
//   const itemsPerPage = 15;
//   let currentPage = 1;
//   let filteredProducts = [...products]; // Initially all products
  
//   // Display Products
//   function displayProducts(page) {
//     const productGrid = document.getElementById("productGrid");
//     productGrid.innerHTML = "";
  
//     const start = (page - 1) * itemsPerPage;
//     const end = start + itemsPerPage;
//     const paginatedProducts = filteredProducts.slice(start, end);
  
//     if (paginatedProducts.length === 0) {
//       productGrid.innerHTML = `<p>No products found</p>`;
//       return;
//     }
  
//     paginatedProducts.forEach(p => {
//       productGrid.innerHTML += `
//         <div class="product-card">
//           <img src="${p.img}" alt="${p.name}">
//           <h3 class="product-title">${p.name}</h3>
//           <p class="product-price">$${p.price}.00</p>
//           <p><small>${p.brand} | ${p.color}</small></p>
//         </div>
//       `;
//     });
//   }
  
//   // Setup Pagination
//   function setupPagination() {
//     const pagination = document.getElementById("pagination");
//     pagination.innerHTML = "";
  
//     const pageCount = Math.ceil(filteredProducts.length / itemsPerPage);
//     for (let i = 1; i <= pageCount; i++) {
//       const button = document.createElement("button");
//       button.textContent = i;
//       if (i === currentPage) button.classList.add("active");
  
//       button.addEventListener("click", () => {
//         currentPage = i;
//         displayProducts(currentPage);
//         setupPagination();
//       });
  
//       pagination.appendChild(button);
//     }
//   }
  
//   // Apply Filters
//   function applyFilters() {
//     const colorValue = document.getElementById("colorFilter").value;
//     const brandValue = document.getElementById("brandFilter").value;
//     const priceValue = document.getElementById("priceFilter").value;
  
//     filteredProducts = products.filter(p => {
//       let match = true;
  
//       if (colorValue !== "all" && p.color !== colorValue) match = false;
//       if (brandValue !== "all" && p.brand !== brandValue) match = false;
  
//       if (priceValue !== "all") {
//         const [min, max] = priceValue.split("-").map(Number);
//         if (!(p.price >= min && p.price <= max)) match = false;
//       }
  
//       return match;
//     });
  
//     currentPage = 1;
//     displayProducts(currentPage);
//     setupPagination();
//   }
  
//   // Event Listeners
//   document.getElementById("colorFilter").addEventListener("change", applyFilters);
//   document.getElementById("brandFilter").addEventListener("change", applyFilters);
//   document.getElementById("priceFilter").addEventListener("change", applyFilters);
  
//   // Init
//   displayProducts(currentPage);
//   setupPagination();
  