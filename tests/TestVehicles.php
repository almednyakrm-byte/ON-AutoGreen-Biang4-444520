<?php
use PHPUnitFrameworkTestCase;
use AppVehicles;
use PHPUnitFrameworkMockObjectMockObject;

class TestVehicles extends TestCase
{
    private $vehicles;

    protected function setUp(): void
    {
        $this->vehicles = new Vehicles();
    }

    public function testGetVehicles()
    {
        // Arrange
        $mockDb = $this->createMock('AppDatabase');
        $mockDb->method('query')->willReturn([['id' => 1, 'name' => 'Vehicle 1']]);
        $this->vehicles->setDatabase($mockDb);

        // Act
        $result = $this->vehicles->getVehicles();

        // Assert
        $this->assertIsArray($result);
        $this->assertCount(1, $result);
    }

    public function testGetVehicle()
    {
        // Arrange
        $mockDb = $this->createMock('AppDatabase');
        $mockDb->method('query')->willReturn([['id' => 1, 'name' => 'Vehicle 1']]);
        $this->vehicles->setDatabase($mockDb);
        $id = 1;

        // Act
        $result = $this->vehicles->getVehicle($id);

        // Assert
        $this->assertIsArray($result);
        $this->assertCount(1, $result);
    }

    public function testAddVehicle()
    {
        // Arrange
        $mockDb = $this->createMock('AppDatabase');
        $mockDb->method('query')->willReturn([['id' => 1, 'name' => 'Vehicle 1']]);
        $this->vehicles->setDatabase($mockDb);
        $data = ['name' => 'Vehicle 2'];

        // Act
        $result = $this->vehicles->addVehicle($data);

        // Assert
        $this->assertTrue($result);
    }

    public function testUpdateVehicle()
    {
        // Arrange
        $mockDb = $this->createMock('AppDatabase');
        $mockDb->method('query')->willReturn([['id' => 1, 'name' => 'Vehicle 1']]);
        $this->vehicles->setDatabase($mockDb);
        $id = 1;
        $data = ['name' => 'Vehicle 2'];

        // Act
        $result = $this->vehicles->updateVehicle($id, $data);

        // Assert
        $this->assertTrue($result);
    }

    public function testDeleteVehicle()
    {
        // Arrange
        $mockDb = $this->createMock('AppDatabase');
        $mockDb->method('query')->willReturn([['id' => 1, 'name' => 'Vehicle 1']]);
        $this->vehicles->setDatabase($mockDb);
        $id = 1;

        // Act
        $result = $this->vehicles->deleteVehicle($id);

        // Assert
        $this->assertTrue($result);
    }
}
