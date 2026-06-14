<?php
use PHPUnitFrameworkTestCase;
use AppMaintenance;
use PHPUnitFrameworkMockObjectMockObject;

class TestMaintenance extends TestCase
{
    private $maintenance;

    protected function setUp(): void
    {
        $this->maintenance = new Maintenance();
    }

    public function testGetMaintenances()
    {
        // Arrange
        $mockDb = $this->createMock('AppDatabase');
        $mockDb->method('query')->willReturn([['id' => 1, 'name' => 'Maintenance 1']]);
        $this->maintenance->setDatabase($mockDb);

        // Act
        $result = $this->maintenance->getMaintenances();

        // Assert
        $this->assertIsArray($result);
        $this->assertCount(1, $result);
    }

    public function testGetMaintenance()
    {
        // Arrange
        $mockDb = $this->createMock('AppDatabase');
        $mockDb->method('query')->willReturn([['id' => 1, 'name' => 'Maintenance 1']]);
        $this->maintenance->setDatabase($mockDb);
        $id = 1;

        // Act
        $result = $this->maintenance->getMaintenance($id);

        // Assert
        $this->assertIsArray($result);
        $this->assertCount(1, $result);
    }

    public function testAddMaintenance()
    {
        // Arrange
        $mockDb = $this->createMock('AppDatabase');
        $mockDb->method('query')->willReturn([['id' => 1, 'name' => 'Maintenance 1']]);
        $this->maintenance->setDatabase($mockDb);
        $data = ['name' => 'Maintenance 2'];

        // Act
        $result = $this->maintenance->addMaintenance($data);

        // Assert
        $this->assertTrue($result);
    }

    public function testUpdateMaintenance()
    {
        // Arrange
        $mockDb = $this->createMock('AppDatabase');
        $mockDb->method('query')->willReturn([['id' => 1, 'name' => 'Maintenance 1']]);
        $this->maintenance->setDatabase($mockDb);
        $id = 1;
        $data = ['name' => 'Maintenance 2'];

        // Act
        $result = $this->maintenance->updateMaintenance($id, $data);

        // Assert
        $this->assertTrue($result);
    }

    public function testDeleteMaintenance()
    {
        // Arrange
        $mockDb = $this->createMock('AppDatabase');
        $mockDb->method('query')->willReturn([['id' => 1, 'name' => 'Maintenance 1']]);
        $this->maintenance->setDatabase($mockDb);
        $id = 1;

        // Act
        $result = $this->maintenance->deleteMaintenance($id);

        // Assert
        $this->assertTrue($result);
    }
}
