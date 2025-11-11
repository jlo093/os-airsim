<?php

namespace App\Console\Commands;

use App\Models\ScheduledFlight;
use Illuminate\Console\Command;

class BookPassengers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'passengers:book 
                           {flight_id : ID of the scheduled flight}
                           {class : Seat class (economy, premium_economy, business, first)}
                           {quantity : Number of passengers to book}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Book passengers on a scheduled flight';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $flightId = $this->argument('flight_id');
        $class = $this->argument('class');
        $quantity = (int) $this->argument('quantity');

        // Validate class
        if (!in_array($class, array_keys(ScheduledFlight::SEAT_CLASSES))) {
            $this->error("Invalid seat class. Available classes: " . implode(', ', array_keys(ScheduledFlight::SEAT_CLASSES)));
            return Command::FAILURE;
        }

        // Find flight
        $flight = ScheduledFlight::with('aircraft')->find($flightId);
        if (!$flight) {
            $this->error("Flight with ID {$flightId} not found.");
            return Command::FAILURE;
        }

        // Display flight info
        $this->info("Flight: {$flight->flight_number} on {$flight->flight_date->format('Y-m-d')}");
        $this->info("Aircraft: {$flight->aircraft->registration}");
        
        // Show current capacity
        $this->newLine();
        $this->info("Current seat status:");
        $this->table(
            ['Class', 'Capacity', 'Booked', 'Available'],
            collect($flight->seat_capacity)->map(function ($capacity, $seatClass) use ($flight) {
                $booked = $flight->seats_booked[$seatClass];
                $available = $capacity - $booked;
                return [
                    ScheduledFlight::SEAT_CLASSES[$seatClass],
                    $capacity,
                    $booked,
                    $available
                ];
            })->toArray()
        );

        // Check if booking is possible
        if (!$flight->hasSeatsAvailable($class, $quantity)) {
            $available = $flight->seats_available[$class] ?? 0;
            $this->error("Cannot book {$quantity} {$class} seats. Only {$available} available.");
            return Command::FAILURE;
        }

        // Confirm booking
        $className = ScheduledFlight::SEAT_CLASSES[$class];
        if (!$this->confirm("Book {$quantity} {$className} seats?")) {
            $this->info("Booking cancelled.");
            return Command::SUCCESS;
        }

        // Process booking
        $success = $flight->bookSeats($class, $quantity);
        
        if ($success) {
            $this->info("✅ Successfully booked {$quantity} {$className} seats!");
            
            // Show updated status
            $flight->refresh();
            $this->newLine();
            $this->info("Updated load factor: " . number_format($flight->load_factor, 1) . "%");
            
            return Command::SUCCESS;
        } else {
            $this->error("❌ Booking failed. Please try again.");
            return Command::FAILURE;
        }
    }
}
