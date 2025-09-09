CREATE TABLE Customers (
    CustomerID      NUMBER PRIMARY KEY,
    Name            VARCHAR2(100),
    Email           VARCHAR2(100),
    JoinDate        DATE,
    Location        VARCHAR2(100)
);
CREATE TABLE Products (
    ProductID       NUMBER PRIMARY KEY,
    ProductName     VARCHAR2(100),
    Category        VARCHAR2(50),
    Price           NUMBER(10,2),
    Stock           NUMBER
);
CREATE TABLE Orders (
    OrderID         NUMBER PRIMARY KEY,
    CustomerID      NUMBER,
    OrderDate       DATE,
    Status          VARCHAR2(50),
    TotalAmount     NUMBER(10,2),
    CONSTRAINT fk_customer
        FOREIGN KEY (CustomerID) REFERENCES Customers(CustomerID)
);
CREATE TABLE OrderDetails (
    OrderDetailID   NUMBER PRIMARY KEY,
    OrderID         NUMBER,
    ProductID       NUMBER,
    Quantity        NUMBER,
    Price           NUMBER(10,2),
    CONSTRAINT fk_order
        FOREIGN KEY (OrderID) REFERENCES Orders(OrderID),
    CONSTRAINT fk_product
        FOREIGN KEY (ProductID) REFERENCES Products(ProductID)
);
CREATE TABLE Payments (
    PaymentID       NUMBER PRIMARY KEY,
    OrderID         NUMBER,
    PaymentDate     DATE,
    PaymentMethod   VARCHAR2(50),
    Amount          NUMBER(10,2),
    CONSTRAINT fk_payment_order
        FOREIGN KEY (OrderID) REFERENCES Orders(OrderID)
);
CREATE TABLE Reviews (
    ReviewID        NUMBER PRIMARY KEY,
    CustomerID      NUMBER,
    ProductID       NUMBER,
    Rating          NUMBER(1),
    ReviewText      CLOB,
    ReviewDate      DATE,
    CONSTRAINT fk_review_customer
        FOREIGN KEY (CustomerID) REFERENCES Customers(CustomerID),
    CONSTRAINT fk_review_product
        FOREIGN KEY (ProductID) REFERENCES Products(ProductID)
);



--1. Sales Performance Analysis
--Total Revenue
SELECT SUM(TotalAmount) AS TotalRevenue FROM Orders WHERE Status = 'Completed';

--Monthly Revenue Trend
SELECT TO_CHAR(OrderDate, 'YYYY-MM') as Month,
       SUM(TotalAmount) AS Revenue
FROM Orders
WHERE Status = 'Completed'
GROUP BY TO_CHAR(OrderDate, 'YYYY-MM')
ORDER BY TO_CHAR(OrderDate, 'YYYY-MM');

--Top-Selling Products by Quantity
SELECT p.ProductName, SUM(od.Quantity) AS TotalSold
FROM OrderDetails od
JOIN Products p ON od.ProductID = p.ProductID
JOIN Orders o ON o.OrderID = od.OrderID
WHERE o.Status = 'Completed'
GROUP BY p.ProductName
ORDER BY TotalSold DESC
FETCH FIRST 10 ROWS ONLY;

--Top Revenue-Generating Products
SELECT p.ProductName, SUM(od.Quantity * od.Price) AS TotalRevenue
FROM OrderDetails od
JOIN Products p ON od.ProductID = p.ProductID
JOIN Orders o ON o.OrderID = od.OrderID
WHERE o.Status = 'Completed'
GROUP BY p.ProductName
ORDER BY TotalRevenue DESC
FETCH FIRST 10 ROWS ONLY;

--Category-Wise Sales
SELECT p.Category, SUM(od.Quantity * od.Price) AS Revenue
FROM OrderDetails od
JOIN Products p ON od.ProductID = p.ProductID
JOIN Orders o ON o.OrderID = od.OrderID
WHERE o.Status = 'Completed'
GROUP BY p.Category;


--2. Customer Insights
--Customers with Highest Spend
SELECT c.Name, SUM(o.TotalAmount) AS TotalSpent
FROM Customers c
JOIN Orders o ON c.CustomerID = o.CustomerID
WHERE o.Status = 'Completed'
GROUP BY c.Name
ORDER BY TotalSpent DESC
FETCH FIRST 1 ROWS ONLY;

--New vs Returning Customers
SELECT
  CASE 
    WHEN COUNT(o.OrderID) = 1 THEN 'New Customer'
    ELSE 'Returning Customer'
  END AS CustomerType,
  COUNT(*) AS TotalCustomers
FROM Orders o
GROUP BY o.CustomerID;

--Average Order Value (AOV)
SELECT AVG(TotalAmount) AS AvgOrderValue
FROM Orders
WHERE Status = 'Completed';

--Order Count Per Customer
SELECT c.Name, COUNT(o.OrderID) AS OrderCount
FROM Customers c
JOIN Orders o ON c.CustomerID = o.CustomerID
GROUP BY c.Name
ORDER BY OrderCount DESC;

--Repeat Customers (More than 1 Order)
SELECT c.Name, COUNT(o.OrderID) AS NUMBER_OF_ORDERS
FROM Customers c
JOIN Orders o ON c.CustomerID = o.CustomerID
GROUP BY c.NAME
HAVING COUNT(o.OrderID) > 1;


--3. Order Management
--Order Status Distribution
SELECT Status, COUNT(1) AS Count
FROM Orders
GROUP BY Status;

--Daily Orders Trend
SELECT OrderDate, COUNT(*) AS Orders
FROM Orders
GROUP BY OrderDate
ORDER BY OrderDate DESC;

--Cancelled Orders Analysis
SELECT p.ProductName, COUNT(*) AS CancelledCount, SUM(OD.QUANTITY) AS QuantityCancelled
FROM OrderDetails od
JOIN Products p ON od.ProductID = p.ProductID
JOIN Orders o ON od.OrderID = o.OrderID
WHERE o.Status = 'Cancelled'
GROUP BY p.ProductName
ORDER BY CancelledCount DESC, QuantityCancelled DESC;


--4. Payment Analytics
--Payment Method Popularity
SELECT PaymentMethod, COUNT(*) AS Count
FROM Payments
GROUP BY PaymentMethod
ORDER BY Count DESC;

--Total Revenue by Payment Method
SELECT PaymentMethod, SUM(Amount) AS Revenue
FROM Payments
GROUP BY PaymentMethod;

--Failed Payments (if tracked)
SELECT COUNT(1) AS FailedPayments
FROM Payments
WHERE AMOUNT = 0;  -- Requires Status column in Payments

--5. Product & Review Analytics
--Average Product Rating
SELECT p.ProductName, AVG(r.Rating) AS AvgRating
FROM Reviews r
JOIN Products p ON r.ProductID = p.ProductID
GROUP BY p.ProductName
ORDER BY AvgRating DESC;

--Products with Most Reviews
SELECT p.ProductName, COUNT(r.ReviewID) AS ReviewCount
FROM Reviews r
JOIN Products p ON r.ProductID = p.ProductID
GROUP BY p.ProductName
ORDER BY ReviewCount DESC;

--Poorly Rated Products (Rating <= 2)
SELECT p.ProductName, AVG(r.Rating) AS AvgRating
FROM Products p
JOIN Reviews r ON p.ProductID = r.ProductID
GROUP BY p.ProductName
HAVING AVG(r.Rating) <= 2
ORDER BY AvgRating ASC;


--6. Advanced Analytics (Window Functions)
--Running Monthly Revenue Total
SELECT 
  TO_CHAR(OrderDate, 'YYYY-MM') AS Month,
  SUM(TotalAmount) AS Revenue,
  SUM(SUM(TotalAmount)) OVER (ORDER BY TO_CHAR(OrderDate, 'YYYY-MM')) AS RunningTotal
FROM Orders
WHERE Status = 'Completed'
GROUP BY TO_CHAR(OrderDate, 'YYYY-MM')
ORDER BY TO_CHAR(OrderDate, 'YYYY-MM');

--First Order Date Per Customer
SELECT CustomerID,
       MIN(OrderDate) AS FirstOrderDate
FROM Orders
GROUP BY CustomerID;

--Customer Order Rank (Latest to Oldest)
SELECT CustomerID, OrderID, OrderDate,
       RANK() OVER (PARTITION BY CustomerID ORDER BY OrderDate DESC) AS OrderRank
FROM Orders;


