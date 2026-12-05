-- Run this script ONCE (F5). Running it again would duplicate sample data.
IF DB_ID(N'Trips') IS NULL
    CREATE DATABASE Trips;
GO

USE Trips;
GO

-- Accounts. UNIQUE email, CHECK role, DEFAULT role.
CREATE TABLE Users (
    user_id   INT IDENTITY(1,1) NOT NULL CONSTRAINT PK_Users PRIMARY KEY,
    name      NVARCHAR(100) NOT NULL,
    email     NVARCHAR(150) NOT NULL CONSTRAINT UQ_Users_Email UNIQUE,
    password  NVARCHAR(255) NOT NULL,       
    phone     NVARCHAR(20)  NOT NULL,
    role      NVARCHAR(20)  NOT NULL  CONSTRAINT DF_Users_role DEFAULT 'user',

    CONSTRAINT CK_Users_Role CHECK (role IN ('user', 'admin'))
);
GO

-- Trips. CHECK protects dates, capacity, seats and price.
CREATE TABLE Trips(
    trip_id         INT IDENTITY(1,1) NOT NULL CONSTRAINT PK_Trips PRIMARY KEY,
    title           NVARCHAR(150) NOT NULL,
    description     NVARCHAR(MAX) NULL,
    start_date      DATE          NOT NULL,
    end_date        DATE          NOT NULL,
    meeting_point   NVARCHAR(200) NOT NULL,
    price           DECIMAL(10,2) NOT NULL,    
    capacity        INT           NOT NULL,
    available_seats INT           NOT NULL,
    cover_image     NVARCHAR(500) NULL,

    CONSTRAINT CK_Trips_Dates          CHECK (end_date > start_date),
    CONSTRAINT CK_Trips_Capacity       CHECK (capacity > 0),
    CONSTRAINT CK_Trips_AvailableSeats CHECK (available_seats BETWEEN 0 AND capacity),
    CONSTRAINT CK_Trips_Price          CHECK (price >= 0)
);
GO

-- Bookings. FOREIGN KEY links each booking to a user and a trip.
CREATE TABLE Bookings(
    booking_id       INT IDENTITY(1,1) NOT NULL CONSTRAINT PK_Bookings PRIMARY KEY,
    user_id          INT           NOT NULL,
    trip_id          INT           NOT NULL,
    number_of_people INT           NOT NULL,
    total_price      DECIMAL(10,2) NOT NULL,
    booking_status   NVARCHAR(30)  NOT NULL CONSTRAINT DF_Bookings_booking_status DEFAULT 'confirmed',
    payment_status   NVARCHAR(30)  NOT NULL CONSTRAINT DF_Bookings_payment_status DEFAULT 'unpaid',
    created_at       DATETIME2     NOT NULL CONSTRAINT DF_Bookings_created_at DEFAULT GETDATE(),

    CONSTRAINT FK_Bookings_Users FOREIGN KEY (user_id) REFERENCES Users (user_id),
    CONSTRAINT FK_Bookings_Trips FOREIGN KEY (trip_id) REFERENCES Trips (trip_id),
    CONSTRAINT CK_Bookings_People        CHECK (number_of_people > 0),
    CONSTRAINT CK_Bookings_TotalPrice    CHECK (total_price >= 0),
    CONSTRAINT CK_Bookings_Status        CHECK (booking_status IN ('confirmed', 'cancelled')),
    CONSTRAINT CK_Bookings_PaymentStatus CHECK (payment_status IN ('unpaid', 'paid'))
);
GO

-- Extra images. ON DELETE CASCADE removes them with the trip.
CREATE TABLE TripImages(
    image_id  INT IDENTITY(1,1) NOT NULL  CONSTRAINT PK_TripImages PRIMARY KEY,
    trip_id   INT           NOT NULL,
    image_url NVARCHAR(500) NOT NULL,

    CONSTRAINT FK_TripImages_Trips FOREIGN KEY (trip_id)
        REFERENCES Trips (trip_id) ON DELETE CASCADE
);
GO

-- Places in each trip (one trip, many places).
CREATE TABLE TripPlaces(
    place_id   INT IDENTITY(1,1) NOT NULL CONSTRAINT PK_TripPlaces PRIMARY KEY,
    trip_id    INT           NOT NULL,
    place_name NVARCHAR(150) NOT NULL,

    CONSTRAINT FK_TripPlaces_Trips FOREIGN KEY (trip_id)
        REFERENCES Trips (trip_id) ON DELETE CASCADE
);
GO

-- Reviews. UNIQUE(user_id, trip_id) = one review per user per trip.
CREATE TABLE dbo.Reviews
(
    review_id  INT IDENTITY(1,1) NOT NULL CONSTRAINT PK_Reviews PRIMARY KEY,
    user_id    INT           NOT NULL,
    trip_id    INT           NOT NULL,
    rating     INT           NOT NULL,
    comment    NVARCHAR(500) NULL,
    created_at DATETIME2     NOT NULL CONSTRAINT DF_Reviews_created_at DEFAULT GETDATE(),

    CONSTRAINT FK_Reviews_Users FOREIGN KEY (user_id) REFERENCES Users (user_id),
    CONSTRAINT FK_Reviews_Trips FOREIGN KEY (trip_id) REFERENCES Trips (trip_id),
    CONSTRAINT CK_Reviews_Rating   CHECK (rating BETWEEN 1 AND 5),
    CONSTRAINT UQ_Reviews_UserTrip UNIQUE (user_id, trip_id)
);