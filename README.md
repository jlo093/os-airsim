# AirSim: Complete Gameplay Guide

## Table of Contents
1. [Getting Started](#getting-started)
2. [Creating Your Airline](#creating-your-airline)
3. [Building Your Fleet](#building-your-fleet)
4. [Route Planning](#route-planning)
5. [Fare Management](#fare-management)
6. [Understanding Passenger Demand](#understanding-passenger-demand)
7. [Financial Management](#financial-management)
8. [Advanced Strategies](#advanced-strategies)
9. [Tips for Success](#tips-for-success)

---

## Getting Started

AirSim is a comprehensive airline management simulation game where you build and operate virtual airlines. You'll manage every aspect of your airline from fleet acquisition to route planning, pricing strategies, and passenger demand.

### First Steps
1. **Create an account** and log into the system
2. You start with a personal balance that can be used to fund your airline ventures
3. **Incorporate your first airline** from the Control Center dashboard
4. Choose your airline's home airport strategically - this affects your initial market presence

---

## Creating Your Airline

### Incorporation Process
When creating an airline, you'll need to specify:

- **Airline Name**: Choose a memorable, professional name
- **IATA Code**: A unique 2-letter code (like "BA" for British Airways)
- **Home Airport**: Your airline's primary base of operations
- **Initial Capital**: Investment you're making in the airline

### IATA Code Requirements
- Must be exactly 2 uppercase letters
- Cannot use reserved codes (XX, YY, ZZ, etc.)
- Must be unique across all airlines
- Choose wisely as this becomes your airline's identity

### Home Airport Selection
Your home airport choice is crucial because:
- It determines your initial market presence
- Affects passenger demand patterns
- Influences fuel costs and operational efficiency
- Sets the foundation for your route network

---

## Building Your Fleet

### Aircraft Acquisition
You can acquire aircraft through two main methods:

#### 1. Factory Orders (New Aircraft)
- **Browse by manufacturer**: Access different aircraft types
- **Purchase vs. Lease**: Choose ownership model based on your capital situation
- **Leasing Terms**: Weekly lease payments with flexible terms
- **Delivery Time**: New aircraft may have delivery delays

#### 2. Second-hand Market
- **Immediate availability**: Pre-owned aircraft ready for service
- **Lower upfront costs**: Reduced purchase prices
- **Condition varies**: Check aircraft history and maintenance status

### Aircraft Types & Capabilities
Different aircraft serve different market segments:

- **Regional Aircraft**: Short-haul routes, smaller airports
- **Narrow-body**: Domestic and short international routes
- **Wide-body**: Long-haul international routes
- **Cargo Aircraft**: Freight operations (if available)

### Fleet Management Considerations
- **Route matching**: Match aircraft capacity to route demand
- **Fuel efficiency**: Consider operating costs per seat-mile
- **Maintenance costs**: Factor in ongoing operational expenses
- **Fleet standardization**: Similar aircraft types reduce training and maintenance costs

---

## Route Planning

### Route Creation Process
Routes are created through a 3-step wizard:

#### Step 1: Airport Selection
- **Origin Airport**: Starting point for your route
- **Destination Airport**: End point for your route
- **Distance calculation**: System automatically calculates flight distance
- **Airport compatibility**: Ensure airports can handle your aircraft type

#### Step 2: Flight Details
- **Flight Number**: Unique identifier for your route
- **Departure/Arrival Times**: Schedule optimization for passenger convenience
- **Flight Duration**: Calculated based on distance and aircraft performance
- **Operating Days**: Select which days of the week to operate

#### Step 3: Aircraft & Schedule Assignment
- **Aircraft Selection**: Choose from your available fleet
- **Schedule Generation**: Create specific flight instances
- **Capacity Management**: Configure seat classes and availability

### Route Strategy
Consider these factors when planning routes:

- **Market Demand**: Use passenger demand data to identify profitable routes
- **Competition**: Analyze existing routes and pricing
- **Geographic Spread**: Balance hub-and-spoke vs. point-to-point networks
- **Seasonal Variations**: Account for demand fluctuations
- **Connection Opportunities**: Enable passenger transfers through your network

---

## Fare Management

### Understanding Fare Structures
Fare structures are complex pricing systems that determine how much passengers pay:

#### Fare Structure Components
- **Route Coverage**: Can cover single routes or multiple airport pairs
- **Seat Classes**: Economy, Premium Economy, Business, First
- **Fare Buckets**: Different price points within each class
- **Booking Restrictions**: Advance purchase requirements, change fees
- **Via Airports**: Support for connecting flights

#### Creating Fare Structures

1. **Basic Setup**
    - Name your fare structure descriptively
    - Select origin and destination airports
    - Choose whether to allow stopovers
    - Set route restrictions

2. **Fare Buckets Configuration**
    - **Price Points**: Set different prices for each class
    - **Availability**: Control how many seats at each price level
    - **Priority**: Order in which buckets are sold
    - **Restrictions**: Booking conditions and change fees

3. **Multi-Airport Support**
    - Configure origin airport groups
    - Set destination airport groups
    - Define via airports for connections
    - Enable flexible routing options

### Pricing Strategy
- **Market Research**: Analyze competitor pricing
- **Demand-Based Pricing**: Higher prices during peak periods
- **Class Differentiation**: Ensure meaningful differences between classes
- **Revenue Management**: Use different price buckets to maximize revenue
- **Connection Pricing**: Price connecting flights competitively

---

## Understanding Passenger Demand

### Passenger Segments
The game simulates realistic passenger behavior with three main segments:

#### Business Travelers (30% of market)
- **Characteristics**: Price-insensitive, time-sensitive
- **Booking Behavior**: Last-minute bookings (0-14 days advance)
- **Class Preference**: Higher willingness to pay for premium classes
- **Timing**: Strong weekday preference, peak morning/evening hours
- **Price Sensitivity**: Low (0.2)

#### Leisure Travelers (50% of market)
- **Characteristics**: Price-sensitive, flexible with timing
- **Booking Behavior**: Plan ahead (3 weeks to 4 months advance)
- **Class Preference**: Strongly prefer economy class
- **Timing**: Weekend preference, avoid business peak hours
- **Price Sensitivity**: High (0.8)

#### VFR (Visiting Friends & Relatives) (20% of market)
- **Characteristics**: Moderate price sensitivity
- **Booking Behavior**: Medium-term planning (1 week to 2 months)
- **Class Preference**: Primarily economy with some premium economy
- **Timing**: No strong day preference
- **Price Sensitivity**: Medium (0.6)

### Airport Traffic Levels
Airports are categorized by passenger volume (1-8 scale):

- **Level 1-2**: Small regional airports (up to 100K passengers)
- **Level 3-4**: Medium airports (100K-2.5M passengers)
- **Level 5-6**: Large airports (2.5M-10M passengers)
- **Level 7-8**: Major hubs (10M+ passengers)

Each level has different:
- **Domestic vs International Mix**: Higher levels have more international traffic
- **Traffic Multipliers**: Affect overall passenger generation
- **Competition Levels**: More airlines at larger airports

### Flight Search Behavior
Passengers can now book both direct and connecting flights:

- **Direct Flights**: Point-to-point travel
- **Connecting Flights**: Up to one stop with 1-12 hour layovers
- **Search Preferences**: Sort by price, availability, and convenience
- **Booking Priority**: Available seats and competitive pricing

---

## Financial Management

### Revenue Streams
- **Passenger Revenue**: Primary income from ticket sales
- **Ancillary Revenue**: Additional services and fees
- **Cargo Revenue**: Freight services (if available)

### Cost Structure
- **Aircraft Costs**: Purchase/lease payments, depreciation
- **Fuel Costs**: Major operational expense, varies by route and aircraft
- **Airport Fees**: Landing fees, gate charges, handling costs
- **Crew Costs**: Pilot and cabin crew salaries and training
- **Maintenance**: Regular aircraft servicing and repairs
- **Administrative**: Overhead costs for running the airline

### Financial Planning
- **Cash Flow Management**: Balance revenue timing with expense obligations
- **Capital Allocation**: Decide between fleet expansion and profitability
- **Risk Management**: Diversify routes and manage fuel price exposure
- **Performance Metrics**: Track key indicators like load factors and yield

---

## Advanced Strategies

### Network Design
- **Hub-and-Spoke**: Concentrate traffic through major hubs
- **Point-to-Point**: Direct services between city pairs
- **Hybrid Models**: Combine both approaches strategically

### Revenue Optimization
- **Dynamic Pricing**: Adjust fares based on demand and booking patterns
- **Capacity Management**: Match aircraft size to route demand
- **Schedule Optimization**: Time flights for maximum passenger appeal
- **Class Mix**: Balance seat classes for optimal revenue per flight

### Competitive Positioning
- **Market Analysis**: Study competitor routes and pricing
- **Differentiation**: Offer unique services or destinations
- **Strategic Partnerships**: Consider codeshare opportunities
- **Market Entry**: Time new route launches strategically

### Fuel Management
- **Hedging Strategies**: Protect against fuel price volatility
- **Contract Negotiations**: Secure favorable fuel supply deals
- **Efficiency Programs**: Invest in fuel-efficient aircraft and operations
- **Route Optimization**: Choose routes that minimize fuel consumption

---

## Tips for Success

### Starting Out
1. **Start Small**: Begin with one profitable route before expanding
2. **Research Markets**: Use demand data to identify opportunities
3. **Conservative Financing**: Don't overextend on aircraft purchases initially
4. **Focus on Basics**: Master route planning and pricing before advanced strategies

### Growth Phase
1. **Network Synergies**: Add routes that complement your existing network
2. **Fleet Standardization**: Limit aircraft types to reduce complexity
3. **Market Leadership**: Dominate key routes rather than competing everywhere
4. **Financial Discipline**: Maintain healthy cash reserves for opportunities

### Optimization
1. **Data-Driven Decisions**: Use passenger and financial data to guide strategy
2. **Continuous Improvement**: Regularly review and adjust routes and pricing
3. **Seasonal Adjustments**: Adapt to demand fluctuations throughout the year
4. **Technology Investment**: Leverage system features for competitive advantage

### Common Pitfalls to Avoid
- **Overexpansion**: Growing too fast can lead to cash flow problems
- **Poor Route Selection**: Flying routes without sufficient demand
- **Pricing Mistakes**: Either pricing too high (losing passengers) or too low (losing profit)
- **Fleet Mismatch**: Using wrong aircraft size for route demand
- **Ignoring Competition**: Not adapting to competitor actions
- **Cash Flow Issues**: Running out of money during expansion phases

### Advanced Techniques
- **Demand Forecasting**: Predict passenger trends for strategic planning
- **Yield Management**: Optimize revenue through sophisticated pricing
- **Network Effects**: Leverage connections to increase overall traffic
- **Market Timing**: Enter and exit routes at optimal times
- **Cost Management**: Continuously optimize operational expenses

---

## Conclusion

AirSim offers a deep and rewarding airline management experience. Success requires balancing multiple factors: passenger demand, competitive dynamics, financial management, and operational efficiency. Start with solid fundamentals, grow strategically, and use data to drive your decisions.

The game's sophisticated passenger behavior modeling, connecting flight capabilities, and comprehensive financial systems create realistic challenges that mirror real airline management. Whether you're building a low-cost regional carrier or a global network airline, the principles in this guide will help you build a successful virtual airline empire.

Remember: In airline management, there's no single path to success. Experiment with different strategies, learn from both successes and failures, and adapt your approach based on market conditions and competitive dynamics.

Good luck building your airline empire!
